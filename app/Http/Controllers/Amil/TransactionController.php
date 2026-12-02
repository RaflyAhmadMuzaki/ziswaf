<?php

namespace App\Http\Controllers\Amil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Amil\RejectDonationRequest;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        // ETHICS: Data donatur ditampilkan dalam bentuk ter-mask (atau Hamba Allah jika anonim) dan pesan doa hanya didekripsi di sisi amil berwenang.
        $donations = Donation::query()
            ->with(['campaign:id,judul,kategori', 'donatur:id,nama_enc,email_enc'])
            ->latest()
            ->paginate(15);

        $kampanyeAktif = Campaign::where('status', 'aktif')->count();
        $totalZakat = (float) Donation::where('status', 'verified')
            ->whereHas('campaign', fn ($q) => $q->where('kategori', 'zakat'))
            ->sum('nominal');
        $totalSedekahWakaf = (float) Donation::where('status', 'verified')
            ->whereHas('campaign', fn ($q) => $q->whereIn('kategori', ['sedekah', 'wakaf']))
            ->sum('nominal');

        return view('amil.transactions.index', [
            'donations' => $donations,
            'kampanyeAktif' => $kampanyeAktif,
            'totalZakat' => $totalZakat,
            'totalSedekahWakaf' => $totalSedekahWakaf,
        ]);
    }

    public function verify(Request $request, Donation $donation, AuditLogger $auditLogger): RedirectResponse
    {
        Gate::authorize('verify', $donation);

        $user = $request->user();
        $donation->update([
            'status' => 'verified',
            'verified_by' => $user->id,
            'alasan_tolak' => null,
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'verify_donation', 'donation', $donation->id);

        return back()->with('success', 'Transaksi donasi berhasil diverifikasi.');
    }

    public function reject(RejectDonationRequest $request, Donation $donation, AuditLogger $auditLogger): RedirectResponse
    {
        Gate::authorize('verify', $donation);

        $user = $request->user();
        $donation->update([
            'status' => 'rejected',
            'verified_by' => $user->id,
            'alasan_tolak' => $request->string('alasan_tolak')->toString(),
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'reject_donation', 'donation', $donation->id);

        return back()->with('success', 'Transaksi donasi ditolak dan dicatat dalam audit trail.');
    }
}
