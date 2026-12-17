<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Tests\TestCase;

class ContactSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear(md5('contact127.0.0.1'));
    }

    public function test_valid_contact_submission_persists_message_and_sends_mail_with_visitor_reply_to(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Selamawit Bekele',
            'email' => 'selam@company.org',
            'subject' => 'Full-Stack Collaboration',
            'message' => 'Hello Abebe, I would like to discuss a Laravel and Vue.js project.',
            'website' => '',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Selamawit Bekele',
            'email' => 'selam@company.org',
            'subject' => 'Full-Stack Collaboration',
            'status' => 'emailed',
        ]);

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            $envelope = $mail->envelope();
            $replyTo = $envelope->replyTo[0] ?? null;

            return $mail->hasTo('abebewubi1125@gmail.com')
                && $replyTo !== null
                && $replyTo->address === 'selam@company.org'
                && $replyTo->name === 'Selamawit Bekele'
                && $envelope->subject === '[Portfolio Inquiry] Full-Stack Collaboration';
        });
    }

    public function test_mail_delivery_failure_preserves_submission_in_database(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('abebewubi1125@gmail.com')
            ->andThrow(new RuntimeException('Simulated SMTP connection failure'));

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Dawit Tadesse',
            'email' => 'dawit@example.org',
            'subject' => 'Internship Opportunity',
            'message' => 'Reaching out about a full-stack internship opportunity.',
            'website' => '',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Dawit Tadesse',
            'email' => 'dawit@example.org',
            'subject' => 'Internship Opportunity',
            'status' => 'mail_failed',
        ]);
    }

    public function test_contact_submission_validates_required_fields(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'Short',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_honeypot_submission_is_silently_ignored_without_saving_or_mailing(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Bot Sender',
            'email' => 'bot@example.com',
            'subject' => 'Spam Offer',
            'message' => 'This is an automated bot message testing the honeypot.',
            'website' => 'https://spam.example.com',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_route_is_rate_limited_gracefully(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'subject' => 'Rate Limit Check',
            'message' => 'Checking that the contact endpoint throttles rapid requests gracefully.',
            'website' => '',
        ];

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->from('/contact')->post('/contact', $payload)->assertRedirect('/contact');
        }

        $this->assertDatabaseCount('contact_messages', 10);

        // Browser / Inertia submissions redirect cleanly back with inline feedback instead of a 429 modal
        $this->from('/contact')
            ->post('/contact', $payload, ['X-Inertia' => 'true'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('throttle')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('contact_messages', 10);

        // Non-Inertia JSON callers still receive HTTP 429
        $this->postJson('/contact', $payload)->assertStatus(429);
    }
}
