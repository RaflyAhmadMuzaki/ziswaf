<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_session_cookie_security_defaults_and_auth_pages_render(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));

        $this->get('/login')->assertOk()->assertSee('Masuk ke AmanahZis');
        $this->get('/register')->assertOk()->assertSee('Daftar Akun Donatur');
    }

    public function test_register_requires_min_10_char_password_and_consent_checkbox(): void
    {
        $this->post('/register', [
            'nama' => 'Ahmad Fauzan',
            'email' => 'ahmad@amanah.id',
            'password' => 'pendek123',
            'password_confirmation' => 'pendek123',
        ])->assertSessionHasErrors(['password', 'persetujuan_data']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_register_creates_donatur_with_pseudonym_and_audit_log(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Ahmad Fauzan',
            'email' => 'ahmad@amanah.id',
            'password' => 'rahasiaAmanah123',
            'password_confirmation' => 'rahasiaAmanah123',
            'persetujuan_data' => '1',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();

        $user = User::findByEmail('ahmad@amanah.id');
        $this->assertNotNull($user);
        $this->assertSame('donatur', $user->role);
        $this->assertMatchesRegularExpression('/^usr_anon_\d{4,6}$/', $user->pseudonym);

        $log = AuditLog::where('aksi', 'register')->first();
        $this->assertNotNull($log);
        $this->assertSame($user->pseudonym, $log->actor_pseudonym);
        $this->assertSame('donatur', $log->actor_role);
    }

    public function test_login_failed_shows_generic_error_and_logs_without_plaintext_email(): void
    {
        User::factory()->create([
            'email_enc' => 'ahmad@amanah.id',
            'email_hash' => User::hashEmail('ahmad@amanah.id'),
            'password' => 'rahasiaAmanah123',
        ]);

        $wrongEmailResponse = $this->post('/login', [
            'email' => 'tidakada@amanah.id',
            'password' => 'salah123456',
        ]);
        $wrongEmailResponse->assertSessionHasErrors('auth');

        $wrongPasswordResponse = $this->post('/login', [
            'email' => 'ahmad@amanah.id',
            'password' => 'salah123456',
        ]);
        $wrongPasswordResponse->assertSessionHasErrors('auth');

        $this->assertSame(
            session('errors')->first('auth'),
            'Gagal masuk. Email atau kata sandi tidak valid.'
        );

        $failedLogs = AuditLog::where('aksi', 'login_failed')->get();
        $this->assertCount(2, $failedLogs);
        foreach ($failedLogs as $log) {
            $this->assertSame('usr_anon_guest', $log->actor_pseudonym);
            $this->assertStringNotContainsString('@', $log->actor_pseudonym);
        }
    }

    public function test_login_redirects_by_role_and_logout_records_audit_log(): void
    {
        $donatur = User::factory()->create([
            'role' => 'donatur',
            'email_enc' => 'donatur@amanah.id',
            'email_hash' => User::hashEmail('donatur@amanah.id'),
            'password' => 'rahasiaAmanah123',
        ]);

        $amil = User::factory()->create([
            'role' => 'amil',
            'email_enc' => 'amil@amanah.id',
            'email_hash' => User::hashEmail('amil@amanah.id'),
            'password' => 'rahasiaAmanah123',
        ]);

        $auditor = User::factory()->create([
            'role' => 'auditor',
            'email_enc' => 'auditor@amanah.id',
            'email_hash' => User::hashEmail('auditor@amanah.id'),
            'password' => 'rahasiaAmanah123',
        ]);

        $this->post('/login', ['email' => 'donatur@amanah.id', 'password' => 'rahasiaAmanah123'])
            ->assertRedirect('/');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['email' => 'amil@amanah.id', 'password' => 'rahasiaAmanah123'])
            ->assertRedirect('/amil');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['email' => 'auditor@amanah.id', 'password' => 'rahasiaAmanah123'])
            ->assertRedirect('/auditor');

        $this->assertSame(3, AuditLog::where('aksi', 'login_success')->count());
        $this->assertSame(2, AuditLog::where('aksi', 'logout')->count());
        $this->assertSame($donatur->pseudonym, AuditLog::where('aksi', 'logout')->first()->actor_pseudonym);
        $this->assertSame($amil->pseudonym, AuditLog::where('aksi', 'login_success')->where('actor_role', 'amil')->first()->actor_pseudonym);
        $this->assertSame($auditor->pseudonym, AuditLog::where('aksi', 'login_success')->where('actor_role', 'auditor')->first()->actor_pseudonym);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'ratelimit@amanah.id',
                'password' => 'salah123456',
            ])->assertSessionHasErrors('auth');
        }

        $this->post('/login', [
            'email' => 'ratelimit@amanah.id',
            'password' => 'salah123456',
        ])->assertStatus(429);
    }
}
