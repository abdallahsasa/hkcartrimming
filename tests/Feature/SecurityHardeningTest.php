<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_web_responses(): void
    {
        $response = $this->get('/en/coming-soon');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_html_sanitizer_strips_scripts_and_event_handlers(): void
    {
        $dirty = '<h2>Title</h2><p onclick="alert(1)">Hello</p><script>alert("xss")</script><a href="javascript:alert(1)">Click</a>';
        $clean = HtmlSanitizer::sanitize($dirty);

        $this->assertStringContainsString('<h2>Title</h2>', $clean);
        $this->assertStringContainsString('<p>Hello</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function test_google_analytics_id_extractor_blocks_arbitrary_scripts(): void
    {
        $this->assertNull(HtmlSanitizer::extractGoogleAnalyticsId('<script>alert(1)</script>'));
        $this->assertSame('G-ABC1234567', HtmlSanitizer::extractGoogleAnalyticsId('G-ABC1234567'));
        $this->assertSame('G-XYZ9876543', HtmlSanitizer::extractGoogleAnalyticsId("<script>gtag('config', 'G-XYZ9876543');</script>"));
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Setting::set('site_launched', '1', 'System');

        $payload = [
            'name' => 'Test User',
            'phone' => '0426 141 315',
            'email' => 'test@example.com',
            'message' => 'Testing rate limit.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/en/contact', $payload);
            $response->assertStatus(302);
        }

        $this->post('/en/contact', $payload)->assertStatus(429);
    }

    public function test_filament_panel_requires_verified_email(): void
    {
        $panel = Panel::make()->id('admin');

        $unverified = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->assertFalse($unverified->canAccessPanel($panel));
        $this->assertTrue($verified->canAccessPanel($panel));
    }

    public function test_local_disk_is_outside_public_directory_and_debug_script_removed(): void
    {
        $localRoot = realpath(config('filesystems.disks.local.root')) ?: config('filesystems.disks.local.root');
        $publicRoot = realpath(public_path()) ?: public_path();

        $this->assertStringStartsNotWith($publicRoot, $localRoot);
        $this->assertFileDoesNotExist(public_path('check.php'));
        $this->assertFileExists(public_path('uploads/.htaccess'));
    }
}
