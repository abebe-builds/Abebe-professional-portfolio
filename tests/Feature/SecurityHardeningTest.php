<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Models\Project;
use App\Services\EmailExistenceChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear(md5('contact127.0.0.1'));
    }

    public function test_web_responses_include_defensive_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    }

    public function test_contact_form_strips_crlf_control_characters_from_header_fields(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'name' => "Visitor\r\nBcc: attacker@evil.test",
            'email' => 'visitor@company.org',
            'subject' => "Inquiry\r\nSubject: Hijacked",
            'message' => 'Hello Abebe, verifying newline stripping on contact fields.',
            'website' => '',
        ]);

        $response->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Visitor Bcc: attacker@evil.test',
            'subject' => 'Inquiry Subject: Hijacked',
            'status' => 'emailed',
        ]);

        Mail::assertSent(ContactInquiryMail::class);
    }

    public function test_email_checker_rejects_smtp_crlf_and_angle_bracket_injection(): void
    {
        $checker = new EmailExistenceChecker;

        $this->assertSame(
            EmailExistenceChecker::STATUS_INVALID,
            $checker->check("victim@gmail.com>\r\nDATA"),
        );
        $this->assertSame(
            EmailExistenceChecker::STATUS_INVALID,
            $checker->check('victim@gmail.com<script>'),
        );
    }

    public function test_projects_controller_ignores_invalid_layer_query_and_sanitizes_unsafe_urls(): void
    {
        $project = Project::create([
            'slug' => 'security-test-build',
            'title' => 'Security Test Build',
            'summary' => 'Testing URL scheme sanitization and strict layer filter.',
            'layer_focus' => 'application',
            'repo_url' => 'javascript:alert(1)',
            'live_url' => 'https://example.org/demo',
            'is_published' => true,
        ]);

        $summary = $project->toSummary();
        $this->assertNull($summary['repo_url']);
        $this->assertSame('https://example.org/demo', $summary['live_url']);

        $this->get('/projects?layer=invalid-injection')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Projects/Index')
                ->where('activeLayer', null)
                ->has('projects', 1),
            );
    }
}
