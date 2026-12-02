<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Donation;
use Illuminate\View\View;

class MacroFinanceController extends Controller
{
    public function index(): View
    {
        // ETHICS: Auditor hanya mengakses agregat makro per kategori dan per asnaf tanpa membuka baris donatur individual (larangan tajassus & data minimization).
        $totalMasuk = (float) Donation::where('status', 'verified')->sum('nominal');
        $totalTersalur = (float) Distribution::sum('nominal');
        $saldoSiapSalur = max(0, $totalMasuk - $totalTersalur);

        $perKategori = [];
        foreach (['zakat', 'sedekah', 'wakaf'] as $kategori) {
            $masuk = (float) Donation::where('status', 'verified')
                ->whereHas('campaign', fn ($q) => $q->where('kategori', $kategori))
                ->sum('nominal');
            $keluar = (float) Distribution::whereHas('campaign', fn ($q) => $q->where('kategori', $kategori))
                ->sum('nominal');

            $perKategori[$kategori] = [
                'masuk' => $masuk,
                'keluar' => $keluar,
            ];
        }

        $asnafList = ['fakir', 'miskin', 'amil', 'muallaf', 'riqab', 'gharim', 'fisabilillah', 'ibnu_sabil'];
        $perAsnafRaw = Distribution::query()
            ->selectRaw('asnaf, SUM(nominal) as total')
            ->groupBy('asnaf')
            ->pluck('total', 'asnaf');

        $perAsnaf = [];
        foreach ($asnafList as $asnaf) {
            $perAsnaf[$asnaf] = (float) ($perAsnafRaw[$asnaf] ?? 0);
        }

        return view('auditor.finance.index', [
            'totalMasuk' => $totalMasuk,
            'totalTersalur' => $totalTersalur,
            'saldoSiapSalur' => $saldoSiapSalur,
            'perKategori' => $perKategori,
            'perAsnaf' => $perAsnaf,
        ]);
    }
}
