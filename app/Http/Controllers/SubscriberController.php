<?php

namespace App\Http\Controllers;

use App\Mail\AdmissionConfirmationMail;
use App\Mail\CareerCounselingConfirmationMail;
use App\Mail\LeadNotificationMail;
use App\Mail\LeadVerificationMail;
use App\Mail\NewsletterSubscriptionConfirmationMail;
use App\Models\LeadConfirmation;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $isImsLead = $request->filled('lead_type');
        $validated = $request->validate($this->rules($isImsLead));

        if (! $isImsLead) {
            if (empty($validated['email']) && empty($validated['phone'])) {
                $message = 'Please provide an email or phone number.';

                if ($request->wantsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return back()->withErrors(['email' => $message])->withInput();
            }

            $this->storeSubscriberAndNotify($validated, false);

            return $this->successResponse($request, 'Thanks! We will be in touch shortly.');
        }

        $validated['email'] = Str::lower($validated['email']);
        $validated['phone'] = $this->normalisePakistaniMobile($validated['phone']);

        if ($validated['phone'] === null) {
            throw ValidationException::withMessages([
                'phone' => 'Enter a valid Pakistani mobile number, for example 03001234567.',
            ]);
        }

        $this->ensureLeadIsHuman($request, $validated);
        $this->ensureLeadIsNotDuplicate($validated);
        $failedConfirmation = $this->sendConfirmationLink($request, $validated);

        if ($failedConfirmation) {
            $imsResponse = $this->sendToIms($validated);

            if ($imsResponse !== null) {
                $failedConfirmation->delete();

                throw ValidationException::withMessages(['form' => $imsResponse]);
            }

            $failedConfirmation->update(['confirmed_at' => now()]);
            $this->storeSubscriberAndNotify($validated, true);

            return $this->successResponse($request, $this->successMessage($validated['lead_type']));
        }

        return $this->successResponse(
            $request,
            'Check your email and confirm your request. We will send it to our team only after you confirm.',
        );
    }

    public function confirm(string $token)
    {
        $confirmation = LeadConfirmation::where('token_hash', hash('sha256', $token))->first();

        if (! $confirmation) {
            return $this->confirmationPage(false, 'This confirmation link is invalid or has already been removed.');
        }

        if ($confirmation->confirmed_at) {
            return $this->confirmationPage(true, 'Your request has already been confirmed.');
        }

        if ($confirmation->expires_at->isPast()) {
            return $this->confirmationPage(false, 'This confirmation link has expired. Please submit the form again.');
        }

        $reserved = DB::transaction(function () use ($confirmation) {
            $record = LeadConfirmation::lockForUpdate()->find($confirmation->id);

            if ($record->confirmed_at) {
                return null;
            }

            if ($record->processing_at && $record->processing_at->gt(now()->subMinute())) {
                return false;
            }

            $record->update(['processing_at' => now()]);

            return $record;
        });

        if ($reserved === null) {
            return $this->confirmationPage(true, 'Your request has already been confirmed.');
        }

        if ($reserved === false) {
            return $this->confirmationPage(true, 'Your request is being confirmed. Please check your email shortly.');
        }

        $imsResponse = $this->sendToIms($reserved->payload);

        if ($imsResponse !== null) {
            $reserved->update(['processing_at' => null]);

            return $this->confirmationPage(false, $imsResponse);
        }

        $reserved->update([
            'confirmed_at' => now(),
            'processing_at' => null,
        ]);
        $this->storeSubscriberAndNotify($reserved->payload, true);

        return $this->confirmationPage(true, $this->successMessage($reserved->lead_type));
    }

    private function rules(bool $isImsLead): array
    {
        $rules = [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'source' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:2048'],
            'institution' => ['nullable', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:5120'],
        ];

        if ($isImsLead) {
            $rules = array_merge($rules, [
                'name' => ['required', 'string', 'max:100', 'regex:/^[\\pL][\\pL .\'-]{1,99}$/u'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'string', 'max:30'],
                'course' => ['nullable', 'string', 'max:255'],
                'campus_id' => ['nullable', 'integer'],
                'gender' => ['nullable', 'in:Male,Female'],
                'lead_type' => ['required', 'in:quick_lead,admission,brochure_lead,website_enrollment'],
                'lead_form_token' => ['required', 'string', 'max:2048'],
                'company_website' => ['present', 'nullable', 'string', 'max:0'],
                'cf-turnstile-response' => ['nullable', 'string', 'max:2048'],
            ]);
        }

        return $rules;
    }

    private function ensureLeadIsHuman(Request $request, array $data): void
    {
        try {
            $formToken = json_decode(Crypt::decrypt($data['lead_form_token']), true, 512, JSON_THROW_ON_ERROR);
            $issuedAt = $formToken['issued_at'] ?? null;
        } catch (\Throwable) {
            $issuedAt = null;
        }

        $age = is_int($issuedAt) ? now()->timestamp - $issuedAt : null;

        if ($age === null || $age < 3 || $age > 7200) {
            throw ValidationException::withMessages([
                'form' => 'Please take a moment to complete the form and try again.',
            ]);
        }

        if (! config('services.turnstile.enabled')) {
            return;
        }

        $secret = config('services.turnstile.secret_key');
        $token = $request->input('cf-turnstile-response');

        if (! $secret || ! $token) {
            throw ValidationException::withMessages([
                'form' => 'Please complete the security check and try again.',
            ]);
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);
        } catch (\Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'form' => 'We could not verify the security check. Please try again.',
            ]);
        }

        $expectedHostname = config('services.turnstile.hostname');
        $hostnameMatches = ! $expectedHostname || data_get($response->json(), 'hostname') === $expectedHostname;

        if (! $response->successful() || ! data_get($response->json(), 'success') || ! $hostnameMatches) {
            throw ValidationException::withMessages([
                'form' => 'Security verification failed. Please refresh the page and try again.',
            ]);
        }
    }

    private function ensureLeadIsNotDuplicate(array $data): void
    {
        $hasRecentConfirmation = LeadConfirmation::query()
            ->where('confirmed_at', '>=', now()->subDays(7))
            ->where(function ($query) use ($data) {
                $query->where('email', $data['email'])->orWhere('phone', $data['phone']);
            })
            ->exists();

        if ($hasRecentConfirmation) {
            throw ValidationException::withMessages([
                'email' => 'We already received a request with these contact details recently.',
            ]);
        }

        $hasPendingConfirmation = LeadConfirmation::query()
            ->where('email', $data['email'])
            ->where('phone', $data['phone'])
            ->where('lead_type', $data['lead_type'])
            ->whereNull('confirmed_at')
            ->where('expires_at', '>=', now())
            ->exists();

        if ($hasPendingConfirmation) {
            throw ValidationException::withMessages([
                'email' => 'A confirmation email was already sent. Please check your inbox or wait for it to expire.',
            ]);
        }
    }

    private function sendConfirmationLink(Request $request, array $data): ?LeadConfirmation
    {
        $token = Str::random(64);
        $payload = Arr::except($data, ['company_website', 'lead_form_token', 'cf-turnstile-response']);

        $confirmation = LeadConfirmation::create([
            'token_hash' => hash('sha256', $token),
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'lead_type' => $payload['lead_type'],
            'payload' => $payload,
            'ip_address' => $request->ip(),
            'expires_at' => now()->addMinutes(30),
        ]);

        try {
            Mail::to($payload['email'])->send(new LeadVerificationMail(
                $payload['name'],
                route('leads.confirm', ['token' => $token]),
            ));
        } catch (\Throwable $exception) {
            report($exception);

            return $confirmation;
        }

        return null;
    }

    private function storeSubscriberAndNotify(array $validated, bool $isImsLead): Subscriber
    {
        $details = Arr::only($validated, ['city', 'message', 'linkedin_url', 'institution', 'qualification']);

        if (isset($validated['document']) && $validated['document'] instanceof UploadedFile) {
            $document = $validated['document'];
            $documentPath = $document->store('job-placement-documents', 'local');

            if ($documentPath === false) {
                throw ValidationException::withMessages([
                    'document' => 'We could not save your document. Please try again.',
                ]);
            }

            $details['document_path'] = $documentPath;
            $details['document_name'] = $document->getClientOriginalName();
        }

        $subscriberData = [
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'source' => $validated['source'] ?? null,
            ...$details,
        ];

        if ($isImsLead && $validated['lead_type'] === 'quick_lead') {
            $subscriberData['source'] = 'Career Counseling - Quick Lead';
        }

        $subscriber = null;

        if (! empty($validated['email'])) {
            $subscriber = Subscriber::where('email', $validated['email'])->first();
        }

        if (! $subscriber && ! empty($validated['phone'])) {
            $subscriber = Subscriber::where('phone', $validated['phone'])->first();
        }

        $wasNewsletterSubscriber = $subscriber && $this->isNewsletterSubscription($subscriber);

        if ($subscriber) {
            $subscriber->fill(array_filter($subscriberData))->save();
        } else {
            $subscriber = Subscriber::create(array_filter($subscriberData));
        }

        $recipient = config('lead-recipients.sources.'.strtolower((string) $subscriber->source))
            ?: config('lead-recipients.default');

        try {
            Mail::to($recipient)->send(new LeadNotificationMail($subscriber, $details));
        } catch (\Throwable $exception) {
            report($exception);
        }

        if ($isImsLead && $validated['lead_type'] === 'quick_lead') {
            try {
                Mail::to($subscriber->email)->send(new CareerCounselingConfirmationMail($subscriber));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        if ($isImsLead && in_array($validated['lead_type'], ['admission', 'brochure_lead', 'website_enrollment'], true)) {
            try {
                Mail::to($subscriber->email)->send(new AdmissionConfirmationMail(
                    $subscriber,
                    $validated['course'] ?? null,
                ));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        if ($this->isNewsletterSubscription($subscriber) && ! $wasNewsletterSubscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterSubscriptionConfirmationMail($subscriber));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return $subscriber;
    }

    private function sendToIms(array $data): ?string
    {
        $leadTypes = [
            'quick_lead' => 'Quick Lead',
            'admission' => 'Admission',
            'brochure_lead' => 'Brochure Lead',
            'website_enrollment' => 'website_enrollment',
        ];

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->post(config('services.ims.web_leads_url'), [
                    'name' => $data['name'],
                    'course' => $data['course'] ?? null,
                    'primary_contact' => $data['phone'],
                    'campus_id' => $data['campus_id'] ?? 9,
                    'gender' => $data['gender'] ?? 'Male',
                    'email' => $data['email'],
                    'city' => $data['city'] ?? 'Faisalabad',
                    'status' => 'Pending',
                    'type' => $leadTypes[$data['lead_type']],
                ]);
        } catch (\Throwable $exception) {
            report($exception);

            return 'We could not submit your request right now. Please try again shortly.';
        }

        if ($response->successful()) {
            return null;
        }

        report(new \RuntimeException('IMS lead submission failed with HTTP status '.$response->status()));

        return data_get($response->json(), 'message')
            ?: 'We could not submit your request. Please check your details and try again.';
    }

    private function normalisePakistaniMobile(string $phone): ?string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($phone, '92') && strlen($phone) === 12) {
            $phone = '0'.substr($phone, 2);
        }

        if (str_starts_with($phone, '3') && strlen($phone) === 10) {
            $phone = '0'.$phone;
        }

        return preg_match('/^03\d{9}$/', $phone) ? $phone : null;
    }

    private function isNewsletterSubscription(Subscriber $subscriber): bool
    {
        return str_starts_with(strtolower((string) $subscriber->source), 'newsletter -');
    }

    private function successResponse(Request $request, string $message)
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }

    private function confirmationPage(bool $success, string $message)
    {
        return response()->view('leads.confirmation', compact('success', 'message'), $success ? 200 : 422);
    }

    private function successMessage(string $leadType): string
    {
        return match ($leadType) {
            'quick_lead' => 'Your free career counseling request has been received. A career advisor will contact you shortly.',
            'admission' => 'Your online admission request has been received. Our admissions team will contact you shortly.',
            'brochure_lead' => 'Your brochure request has been received. Our team will share the course information shortly.',
            'website_enrollment' => 'Your enrollment request has been received. Our admissions team will guide you through the next steps.',
        };
    }
}
