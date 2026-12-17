<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Services\EmailExistenceChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Mockery;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear(md5('contact127.0.0.1'));
    }

    public function test_confirmed_nonexistent_email_is_rejected_politely(): void
    {
        Mail::fake();

        $mock = Mockery::mock(EmailExistenceChecker::class);
        $mock->shouldReceive('check')
            ->once()
            ->with('randomuser837291@gmail.com')
            ->andReturn(EmailExistenceChecker::STATUS_INVALID);

        $this->app->instance(EmailExistenceChecker::class, $mock);

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Test Visitor',
            'email' => 'randomuser837291@gmail.com',
            'subject' => 'Project Inquiry',
            'message' => 'Testing rejection of confirmed nonexistent mailbox.',
            'website' => '',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_uncertain_email_verification_allows_submission(): void
    {
        Mail::fake();

        $mock = Mockery::mock(EmailExistenceChecker::class);
        $mock->shouldReceive('check')
            ->once()
            ->with('recruiter@company-catchall.com')
            ->andReturn(EmailExistenceChecker::STATUS_UNCERTAIN);

        $this->app->instance(EmailExistenceChecker::class, $mock);

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Recruiter',
            'email' => 'recruiter@company-catchall.com',
            'subject' => 'Full-Stack Role',
            'message' => 'Hello Abebe, reaching out from a corporate domain.',
            'website' => '',
        ]);

        $response
            ->assertRedirect('/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'recruiter@company-catchall.com',
            'status' => 'emailed',
        ]);

        Mail::assertSent(ContactInquiryMail::class);
    }

    public function test_malformed_email_bails_before_existence_checker(): void
    {
        Mail::fake();

        $mock = Mockery::mock(EmailExistenceChecker::class);
        $mock->shouldNotReceive('check');

        $this->app->instance(EmailExistenceChecker::class, $mock);

        $this->from('/contact')->post('/contact', [
            'name' => 'Visitor',
            'email' => 'not-an-email',
            'subject' => 'Hello',
            'message' => 'Message long enough to pass validation rules.',
            'website' => '',
        ])->assertSessionHasErrors('email');
    }

    public function test_smtp_response_interpreter_handles_nonexistent_vs_uncertain_codes(): void
    {
        $checker = new EmailExistenceChecker;

        $this->assertSame(
            EmailExistenceChecker::STATUS_VALID,
            $checker->interpretRcptResponse('250 2.1.5 OK'),
        );

        $this->assertSame(
            EmailExistenceChecker::STATUS_INVALID,
            $checker->interpretRcptResponse('550-5.1.1 The email account that you tried to reach does not exist.'),
        );

        // Policy/IP block (5.7.1) must NOT falsely reject legitimate users
        $this->assertSame(
            EmailExistenceChecker::STATUS_UNCERTAIN,
            $checker->interpretRcptResponse('550 5.7.1 Service unavailable; Client host blocked'),
        );

        // Temporary greylisting or rate limiting must fail-open
        $this->assertSame(
            EmailExistenceChecker::STATUS_UNCERTAIN,
            $checker->interpretRcptResponse('421 4.7.28 Temporary rate limit exceeded'),
        );

        $this->assertSame(
            EmailExistenceChecker::STATUS_UNCERTAIN,
            $checker->interpretRcptResponse(''),
        );
    }

    public function test_optional_zerobounce_api_respects_fail_open_rules(): void
    {
        config([
            'portfolio.email_verification.dns_check' => false,
            'portfolio.email_verification.smtp_probe' => false,
            'portfolio.email_verification.zerobounce_api_key' => 'test-key',
        ]);

        Http::fake([
            'https://api.zerobounce.net/*' => Http::sequence()
                ->push(['status' => 'invalid', 'sub_status' => 'mailbox_not_found'], 200)
                ->push(['status' => 'catch-all', 'sub_status' => ''], 200)
                ->push(['status' => 'unknown', 'sub_status' => 'greylisted'], 200)
                ->push(['status' => 'valid', 'sub_status' => ''], 200)
                ->push('Server Error', 500),
        ]);

        $checker = new EmailExistenceChecker;

        $this->assertSame(EmailExistenceChecker::STATUS_INVALID, $checker->check('missing1@gmail.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_UNCERTAIN, $checker->check('someone@corp.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_UNCERTAIN, $checker->check('busy@yahoo.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_VALID, $checker->check('real@gmail.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_UNCERTAIN, $checker->check('fallback@example.org'));
    }

    public function test_disposable_and_reserved_domains_are_rejected_locally(): void
    {
        config([
            'portfolio.email_verification.dns_check' => true,
            'portfolio.email_verification.smtp_probe' => false,
        ]);

        $checker = new EmailExistenceChecker;

        $this->assertSame(EmailExistenceChecker::STATUS_INVALID, $checker->check('throwaway@mailinator.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_INVALID, $checker->check('fake@yopmail.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_INVALID, $checker->check('nobody@example.com'));
        $this->assertSame(EmailExistenceChecker::STATUS_INVALID, $checker->check('dev@app.localhost'));

        $this->assertFalse($checker->isReservedOrDisposableDomain('gmail.com'));
        $this->assertFalse($checker->isReservedOrDisposableDomain('wu.edu.et'));
    }

    public function test_parked_mail_hosts_are_detected_without_flagging_real_providers(): void
    {
        $checker = new EmailExistenceChecker;

        $this->assertTrue($checker->isParkedMailHost('park-mx.above.com'));
        $this->assertTrue($checker->isParkedMailHost('mail.sedoparking.com.'));
        $this->assertTrue($checker->isParkedMailHost('mx.parkingcrew.net'));

        $this->assertFalse($checker->isParkedMailHost('gmail-smtp-in.l.google.com'));
        $this->assertFalse($checker->isParkedMailHost('outlook-com.olc.protection.outlook.com'));
        $this->assertFalse($checker->isParkedMailHost('mail.blazetechnology.et'));
    }
}
