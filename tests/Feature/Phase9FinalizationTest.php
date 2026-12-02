<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase9FinalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_fictional_data_and_valid_audit_chain(): void
    {
        $this->seed();

        $this->assertSame(1, User::where('role', 'auditor')->count());
        $this->assertSame(2, User::where('role', 'amil')->count());
        $this->assertSame(5, User::where('role', 'donatur')->count());
        $this->assertSame(8, Campaign::count());
        $this->assertGreaterThanOrEqual(3, Setting::count());
        $this->assertGreaterThanOrEqual(3, Distribution::count());
        $this->assertTrue(Donation::where('status', 'verified')->exists());
        $this->assertTrue(Donation::where('status', 'pending')->exists());
        $this->assertTrue(Donation::where('status', 'rejected')->exists());

        $this->assertGreaterThanOrEqual(5, AuditLog::count());
        $this->assertNull(app(AuditLogger::class)->verifyChain());
    }

    public function test_security_headers_are_applied_to_web_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
    }

    public function test_rbac_blocks_cross_role_access_between_donatur_amil_and_auditor(): void
    {
        $this->seed();

        $donatur = User::where('role', 'donatur')->firstOrFail();
        $auditor = User::where('role', 'auditor')->firstOrFail();

        $this->actingAs($donatur)->get('/amil')->assertForbidden();
        $this->actingAs($donatur)->get('/auditor')->assertForbidden();
        $this->actingAs($auditor)->get('/amil/transaksi')->assertForbidden();
        $this->actingAs($auditor)->get('/donasi')->assertForbidden();
    }

    public function test_readme_and_demo_script_exist_with_required_group_header_and_honest_disclosures(): void
    {
        $readme = file_get_contents(base_path('README.md'));
        $this->assertStringStartsWith('Dibuat dan disusun oleh Kelompok 6:', $readme);
        $this->assertStringContainsString('Muhammad Faishal Al Bukhari - 1247050018', $readme);
        $this->assertStringContainsString('tamper-evident', $readme);
        $this->assertStringContainsStringIgnoringCase('bukan', $readme);

        $this->assertFileExists(base_path('docs/DEMO_SCRIPT.md'));
    }
}
