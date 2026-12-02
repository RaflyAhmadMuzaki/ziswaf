<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auditor\StoreStaffRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = User::query()
            ->whereIn('role', ['amil', 'auditor'])
            ->latest()
            ->paginate(15);

        return view('auditor.staff.index', [
            'staff' => $staff,
        ]);
    }

    public function store(StoreStaffRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $email = mb_strtolower(trim($request->string('email')->toString()));

        if (User::findByEmail($email) !== null) {
            return back()
                ->withInput($request->only(['nama', 'email', 'role']))
                ->withErrors(['email' => 'Email staf sudah terdaftar.']);
        }

        $plainPassword = Str::password(14);
        $staffUser = User::create([
            'pseudonym' => $this->generatePseudonym(),
            'role' => $request->string('role')->toString(),
            'nama_enc' => trim($request->string('nama')->toString()),
            'email_enc' => $email,
            'email_hash' => User::hashEmail($email),
            'password' => $plainPassword,
            'status' => 'active',
        ]);

        $actor = $request->user();
        $auditLogger->log($actor->pseudonym, $actor->role, 'create_staff', 'user', $staffUser->id);

        return redirect()
            ->route('auditor.staff.index')
            ->with('success', 'Akun staf baru berhasil dibuat.')
            ->with('generated_staff_credentials', [
                'pseudonym' => $staffUser->pseudonym,
                'role' => $staffUser->role,
                'email' => $email,
                'password' => $plainPassword,
            ]);
    }

    public function toggleStatus(Request $request, User $user, AuditLogger $auditLogger): RedirectResponse
    {
        abort_unless(in_array($user->role, ['amil', 'auditor'], true), 403);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['staff' => 'Auditor tidak dapat menonaktifkan akunnya sendiri.']);
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        $actor = $request->user();
        $aksi = $newStatus === 'inactive' ? 'deactivate_staff' : 'activate_staff';
        $auditLogger->log($actor->pseudonym, $actor->role, $aksi, 'user', $user->id);

        return back()->with('success', 'Status staf berhasil diperbarui.');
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
