<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $email = mb_strtolower(trim($request->string('email')->toString()));
        $password = $request->string('password')->toString();

        // ETHICS: Pencarian akun menggunakan blind index email_hash agar tidak ada indeks email plaintext di database.
        $user = User::findByEmail($email);

        if (
            $user === null
            || $user->status !== 'active'
            || $user->anonymized_at !== null
            || ! Hash::check($password, $user->password)
        ) {
            // ETHICS: Kegagalan login dicatat dengan pseudonim generik (tanpa email percobaan) dan pesan error seragam untuk mencegah enumerasi akun.
            $auditLogger->log('usr_anon_guest', 'guest', 'login_failed', 'auth', null);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['auth' => 'Gagal masuk. Email atau kata sandi tidak valid.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $auditLogger->log($user->pseudonym, $user->role, 'login_success', 'user', $user->id);

        $defaultTarget = match ($user->role) {
            'amil' => '/amil',
            'auditor' => '/auditor',
            default => '/',
        };

        return redirect()->intended($defaultTarget);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $email = mb_strtolower(trim($request->string('email')->toString()));

        if (User::findByEmail($email) !== null) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        $user = User::create([
            'pseudonym' => $this->generatePseudonym(),
            'role' => 'donatur',
            'nama_enc' => trim($request->string('nama')->toString()),
            'email_enc' => $email,
            'email_hash' => User::hashEmail($email),
            'password' => $request->string('password')->toString(),
            'status' => 'active',
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'register', 'user', $user->id);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Akun donatur berhasil dibuat.');
    }

    public function logout(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            $auditLogger->log($user->pseudonym, $user->role, 'logout', 'user', $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sesi amanah.');
    }

    private function generatePseudonym(): string
    {
        for ($i = 0; $i < 20; $i++) {
            $candidate = 'usr_anon_' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            if (! User::where('pseudonym', $candidate)->exists()) {
                return $candidate;
            }
        }

        return 'usr_anon_' . random_int(100000, 999999);
    }
}
