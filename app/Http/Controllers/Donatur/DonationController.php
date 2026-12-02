<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donatur\StoreDonationRequest;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function create(Request $request): View
    {
        $campaigns = Campaign::query()
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $selectedCampaignId = $request->integer('campaign_id');
        if ($selectedCampaignId === 0 && $request->filled('kategori')) {
            $selectedCampaignId = (int) ($campaigns->firstWhere('kategori', $request->string('kategori')->toString())?->id ?? 0);
        }
        if ($selectedCampaignId === 0) {
            $selectedCampaignId = (int) ($campaigns->first()?->id ?? 0);
        }

        $prefilledNominal = $request->integer('nominal') > 0 ? $request->integer('nominal') : null;

        return view('donatur.donasi.create', [
            'campaigns' => $campaigns,
            'selectedCampaignId' => $selectedCampaignId,
            'prefilledNominal' => $prefilledNominal,
        ]);
    }

    public function store(StoreDonationRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();
        $pesanDoa = trim((string) $request->input('pesan_doa', ''));

        $donation = Donation::create([
            'campaign_id' => $request->integer('campaign_id'),
            'donatur_id' => $user->id,
            'nominal' => $request->input('nominal'),
            // ETHICS: Opsi anonim dan sembunyikan nominal menjaga keikhlasan sedekah serta melindungi privasi donatur (larangan tajassus).
            'is_anonymous' => $request->boolean('is_anonymous'),
            'hide_amount' => $request->boolean('hide_amount'),
            // ETHICS: pesan_doa_enc dienkripsi otomatis memakai AES-256-GCM sehingga hanya amil penyalur yang dapat membacanya.
            'pesan_doa_enc' => $pesanDoa !== '' ? $pesanDoa : null,
            'status' => 'pending',
            'payment_ref' => 'AMN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'create_donation', 'donation', $donation->id);

        return redirect()->route('donasi.payment', $donation);
    }

    public function payment(Request $request, Donation $donation): View
    {
        abort_unless($donation->donatur_id === $request->user()->id, 403);

        return view('donatur.donasi.payment', [
            'donation' => $donation->load('campaign'),
        ]);
    }

    public function confirmPayment(Request $request, Donation $donation, AuditLogger $auditLogger): RedirectResponse
    {
        abort_unless($donation->donatur_id === $request->user()->id, 403);

        $validated = $request->validate([
            'metode' => ['required', 'string', 'in:QRIS,Virtual Account,Transfer Bank'],
        ]);

        $baseRef = Str::contains((string) $donation->payment_ref, ' · ')
            ? Str::after((string) $donation->payment_ref, ' · ')
            : (string) $donation->payment_ref;

        $donation->update([
            'payment_ref' => $validated['metode'] . ' · ' . $baseRef,
        ]);

        $user = $request->user();
        $auditLogger->log($user->pseudonym, $user->role, 'confirm_payment_simulation', 'donation', $donation->id);

        return redirect()->route('donasi.success', $donation);
    }

    public function success(Request $request, Donation $donation): View
    {
        abort_unless($donation->donatur_id === $request->user()->id, 403);

        return view('donatur.donasi.success', [
            'donation' => $donation->load('campaign'),
        ]);
    }

    public function receipt(Request $request, Donation $donation): View
    {
        abort_unless($donation->donatur_id === $request->user()->id, 403);

        return view('donatur.donasi.receipt', [
            'donation' => $donation->load(['campaign', 'donatur']),
        ]);
    }
}
