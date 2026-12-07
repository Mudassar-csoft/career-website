<?php

namespace Tests\Feature;

use App\Mail\AdmissionConfirmationMail;
use App\Mail\LeadVerificationMail;
use App\Models\LeadConfirmation;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdmissionConfirmationMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_uses_the_admissions_mailbox_for_admission_confirmations(): void
    {
        $mail = new AdmissionConfirmationMail(new Subscriber([
            'name' => 'Test Student',
            'email' => 'student@example.com',
        ]), 'Web Development Certification');

        $envelope = $mail->envelope();

        $this->assertSame('admissions@career.edu.pk', $envelope->from->address);
        $this->assertSame('admissions@career.edu.pk', $envelope->replyTo[0]->address);
        $this->assertSame('Start Your Learning Journey with Career Institute', $envelope->subject);
    }

    public function test_it_only_sends_admission_leads_to_ims_after_email_confirmation(): void
    {
        Http::fake(['*' => Http::response([], 200)]);
        Mail::fake();

        foreach (['admission', 'brochure_lead', 'website_enrollment'] as $index => $leadType) {
            $response = $this->postJson(route('subscribers.store'), [
                'name' => 'Test Student',
                'email' => "student{$index}@example.com",
                'phone' => "0314000000{$index}",
                'course' => 'Web Development Certification',
                'lead_type' => $leadType,
                'company_website' => '',
                'lead_form_token' => $this->leadFormToken(),
            ]);

            $response->assertOk();
        }

        Http::assertNothingSent();
        Mail::assertSent(LeadVerificationMail::class, 3);

        Mail::sent(LeadVerificationMail::class)->each(function (LeadVerificationMail $mail) {
            $this->get($mail->confirmationUrl)->assertOk();
        });

        Mail::assertSent(AdmissionConfirmationMail::class, 3);
    }

    public function test_it_sends_a_lead_to_ims_when_the_confirmation_email_cannot_be_sent(): void
    {
        Http::fake(['*' => Http::response([], 200)]);
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP is unavailable'));

        $this->postJson(route('subscribers.store'), [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'phone' => '03140000000',
            'course' => 'Web Development Certification',
            'lead_type' => 'admission',
            'company_website' => '',
            'lead_form_token' => $this->leadFormToken(),
        ])->assertOk();

        Http::assertSent(fn ($request) => $request['type'] === 'Admission');
        $this->assertDatabaseHas('subscribers', ['email' => 'student@example.com']);
        $this->assertNotNull(LeadConfirmation::firstOrFail()->confirmed_at);
    }

    private function leadFormToken(): string
    {
        return encrypt(json_encode([
            'issued_at' => now()->subSeconds(4)->timestamp,
            'nonce' => str()->random(24),
        ], JSON_THROW_ON_ERROR));
    }
}
