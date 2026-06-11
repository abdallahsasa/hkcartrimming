<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HKCarTrimmingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Initialize default settings for testing
        Setting::set('business_name', 'HK Car Trimming', 'General');
        Setting::set('phone', '0426 141 315', 'Contact');
        Setting::set('site_launched', '1', 'System'); // launched by default for other tests
    }

    /**
     * Test public visitors are redirected to coming soon if site not launched.
     */
    public function test_unlaunched_site_redirects_visitors_to_coming_soon(): void
    {
        Setting::set('site_launched', '0', 'System'); // explicitly unlaunch

        $response = $this->get('/');
        $response->assertRedirect(route('coming-soon', ['locale' => 'en']));

        $comingSoonResponse = $this->get(route('coming-soon', ['locale' => 'en']));
        $comingSoonResponse->assertStatus(200);
    }

    /**
     * Test logged in administrator bypasses coming soon lock.
     */
    public function test_authenticated_admin_can_preview_unlaunched_site(): void
    {
        Setting::set('site_launched', '0', 'System'); // explicitly unlaunch
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/en');
        $response->assertStatus(200);
    }

    /**
     * Test launched site is accessible to public.
     */
    public function test_launched_site_is_accessible_to_public(): void
    {
        Setting::set('site_launched', '1', 'System');

        $response = $this->get('/en');
        $response->assertStatus(200);
    }

    /**
     * Test contact form submits successfully.
     */
    public function test_contact_form_submits_and_creates_lead(): void
    {
        $this->assertDatabaseCount('leads', 0);

        $response = $this->post(route('contact.store', ['locale' => 'en']), [
            'name' => 'Abdullah Alsasa',
            'phone' => '0426 141 315',
            'email' => 'abdullah@example.com',
            'message' => 'Need to wrap my BMW steering wheel in leather.',
            'source' => 'Test Source',
            'page_url' => 'http://localhost/test',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('leads', 1);

        $lead = Lead::first();
        $this->assertEquals('Abdullah Alsasa', $lead->name);
        $this->assertEquals('0426 141 315', $lead->phone);
        $this->assertEquals('new', $lead->status);
    }

    /**
     * Test contact form validation constraints.
     */
    public function test_contact_form_fails_on_missing_required_fields(): void
    {
        $response = $this->post(route('contact.store', ['locale' => 'en']), [
            'name' => '',
            'phone' => '',
            'message' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name', 'phone', 'message']);
        $this->assertDatabaseCount('leads', 0);
    }

    /**
     * Test sitemap route generates valid xml response.
     */
    public function test_sitemap_returns_xml_response(): void
    {
        Setting::set('site_launched', '1', 'System');

        $response = $this->get(route('sitemap'));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/xml', $response->headers->get('Content-Type'));
    }

    /**
     * Test robots.txt response.
     */
    public function test_robots_txt_returns_text_response(): void
    {
        Setting::set('site_launched', '1', 'System');

        $response = $this->get(route('robots'));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/plain', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Sitemap:', $response->getContent());
    }
}
