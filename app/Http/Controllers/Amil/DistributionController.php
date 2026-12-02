<?php

namespace App\Http\Controllers\Amil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Amil\StoreDistributionRequest;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function index(): View
    {
        $distributions = Distribution::query()
            ->with(['campaign:id,judul,kategori'])
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15);

        $campaigns = Campaign::query()
            ->withSum(['donations as terkumpul' => fn ($q) => $q->where('status', 'verified')], 'nominal')
            ->withSum('distributions as tersalurkan', 'nominal')
            ->orderBy('judul')
            ->get();

        return view('amil.distributions.index', [
            'distributions' => $distributions,
            'campaigns' => $campaigns,
        ]);
    }

    public function store(StoreDistributionRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $user, $auditLogger): void {
            $campaign = Campaign::query()
                ->whereKey((int) $validated['campaign_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $verifiedTotal = (float) Donation::query()
                ->where('campaign_id', $campaign->id)
                ->where('status', 'verified')
                ->sum('nominal');

            $distributedTotal = (float) Distribution::query()
                ->where('campaign_id', $campaign->id)
                ->sum('nominal');

            $availableBalance = $verifiedTotal - $distributedTotal;
            $requestedAmount = (float) $validated['nominal'];

            // ETHICS: Pengecekan saldo atomik mencegah penyaluran melebihi dana amanah yang terverifikasi (hifz al-mal & QS An-Nisa:58 [VERIFIKASI TIM]).
            if ($requestedAmount > $availableBalance) {
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal penyaluran melebihi saldo tersedia kampanye (Rp ' . number_format(max(0, $availableBalance), 0, ',', '.') . ').',
                ]);
            }

            $distribution = Distribution::create([
                'campaign_id' => $campaign->id,
                'amil_id' => $user->id,
                'nominal' => $requestedAmount,
                'asnaf' => $validated['asnaf'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $auditLogger->log($user->pseudonym, $user->role, 'create_distribution', 'distribution', $distribution->id);
        });

        return redirect()->route('amil.distributions.index')->with('success', 'Penyaluran dana berhasil dicatat.');
    }
}
