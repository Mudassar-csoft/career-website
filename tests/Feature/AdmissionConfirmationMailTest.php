<?php

namespace Tests\Feature;

use App\Mail\AdmissionConfirmationMail;
use App\Mail\LeadNotificationMail;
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

    public function test_it_sends_admission_leads_to_ims_immediately_and_queues_emails(): void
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
                'lead_form_token' => $this->leadFormToken(),
            ]);

            $response->assertOk();
        }

        Http::assertSentCount(3);
        Mail::assertQueued(LeadNotificationMail::class, 3);
        Mail::assertQueued(AdmissionConfirmationMail::class, 3);
    }

    private function leadFormToken(): string
    {
        return encrypt(json_encode([
            'issued_at' => now()->subSeconds(4)->timestamp,
            'nonce' => str()->random(24),
        ], JSON_THROW_ON_ERROR));
    }
}
