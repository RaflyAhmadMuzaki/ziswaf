<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donatur\DeleteAccountRequest;
use App\Models\DataRequest;
use App\Models\Donation;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PrivacyDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $donations = Donation::query()
            ->where('donatur_id', $user->id)
            ->with('campaign:id,judul,kategori')
            ->latest()
            ->get();

        $totalNominal = (float) $donations->sum('nominal');
        $verifiedCount = $donations->where('status', 'verified')->count();

        return view('donatur.privacy', [
            'user' => $user,
            'donations' => $donations,
            'totalNominal' => $totalNominal,
            'verifiedCount' => $verifiedCount,
        ]);
    }

    public function updateVisibility(Request $request, Donation $donation, AuditLogger $auditLogger): RedirectResponse
    {
        abort_unless($donation->donatur_id === $request->user()->id, 403);

        $donation->update([
            'is_anonymous' => $request->boolean('is_anonymous'),
            'hide_amount' => $request->boolean('hide_amount'),
        ]);

        $user = $request->user();
        $auditLogger->log($user->pseudonym, $user->role, 'update_donation_privacy', 'donation', $donation->id);

        return back()->with('success', 'Preferensi privasi berhasil disimpan secara otomatis');
    }

    public function exportJson(Request $request, AuditLogger $auditLogger): JsonResponse
    {
        $user = $request->user();

        $donations = Donation::query()
            ->where('donatur_id', $user->id)
            ->with('campaign:id,judul,kategori')
            ->latest()
            ->get();

        // ETHICS: Hak portabilitas data pribadi (hanya milik donatur sendiri) dicatat di data_requests dan audit_logs.
        $dataRequest = DataRequest::create([
            'user_id' => $user->id,
            'jenis' => 'ekspor',
            'status' => 'completed',
            'requested_at' => now(),
            'processed_at' => now(),
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'export_personal_data', 'data_request', $dataRequest->id);

        $payload = [
            'exported_at' => now()->toIso8601String(),
            'akun' => [
                'pseudonym' => $user->pseudonym,
                'role' => $user->role,
                'nama' => $user->nama_enc,
                'email' => $user->email_enc,
                'status' => $user->status,
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            'riwayat_donasi' => $donations->map(static fn (Donation $d): array => [
                'id' => $d->id,
                'payment_ref' => $d->payment_ref,
                'kampanye' => $d->campaign?->judul,
                'kategori' => $d->campaign?->kategori,
                'nominal' => (float) $d->nominal,
                'is_anonymous' => $d->is_anonymous,
                'hide_amount' => $d->hide_amount,
                'pesan_doa' => $d->pesan_doa_enc,
                'status' => $d->status,
                'created_at' => $d->created_at?->toIso8601String(),
            ])->all(),
        ];

        return response()->json(
            $payload,
            200,
            ['Content-Disposition' => 'attachment; filename="amanahzis-data-' . $user->pseudonym . '.json"'],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }

    public function deleteAccount(DeleteAccountRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $auditLogger): void {
            $pseudonym = $user->pseudonym;
            $role = $user->role;
            $userId = $user->id;

            DataRequest::create([
                'user_id' => $userId,
                'jenis' => 'hapus',
                'status' => 'completed',
                'requested_at' => now(),
                'processed_at' => now(),
            ]);

            // ETHICS: Trade-off Amanah vs Privasi — baris donasi TIDAK dihapus agar total pembukuan zakat/sedekah tetap sah (hifz al-mal, QS An-Nisa:58 [VERIFIKASI TIM]), namun donatur_id diputus (NULL) dan pesan_doa_enc dihapus (Right to be Forgotten / hifz al-irdh).
            Donation::query()
                ->where('donatur_id', $userId)
                ->update([
                    'donatur_id' => null,
                    'is_anonymous' => true,
                    'pesan_doa_enc' => null,
                ]);

            $user->forceFill([
                'nama_enc' => 'Hamba Allah (Dihapus)',
                'email_enc' => 'deleted@amanah.local',
                'email_hash' => null,
                'status' => 'anonymized',
                'anonymized_at' => now(),
                'remember_token' => null,
            ])->save();

            $auditLogger->log($pseudonym, $role, 'delete_account_anonymized', 'user', $userId);
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun dihapus. Riwayat donasi dianonimkan (Right to be Forgotten).');
    }
}
