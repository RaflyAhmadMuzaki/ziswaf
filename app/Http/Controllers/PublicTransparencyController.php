<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use Illuminate\View\View;

class PublicTransparencyController extends Controller
{
    public function index(): View
    {
        // ETHICS: Halaman transparansi publik hanya menampilkan angka agregat makro tanpa identitas donatur maupun penerima (larangan tajassus & hifz al-irdh).
        $totalTerkumpul = (float) Donation::where('status', 'verified')->sum('nominal');
        $totalTersalur = (float) Distribution::sum('nominal');
        $saldoAmanah = max(0, $totalTerkumpul - $totalTersalur);

        $perKategori = [];
        foreach (['zakat', 'sedekah', 'wakaf'] as $kategori) {
            $perKategori[$kategori] = [
                'terkumpul' => (float) Donation::where('status', 'verified')
                    ->whereHas('campaign', fn ($q) => $q->where('kategori', $kategori))
                    ->sum('nominal'),
                'tersalur' => (float) Distribution::whereHas('campaign', fn ($q) => $q->where('kategori', $kategori))
                    ->sum('nominal'),
            ];
        }

        $asnafList = ['fakir', 'miskin', 'amil', 'muallaf', 'riqab', 'gharim', 'fisabilillah', 'ibnu_sabil'];
        $rawAsnaf = Distribution::query()
            ->selectRaw('asnaf, SUM(nominal) as total')
            ->groupBy('asnaf')
            ->pluck('total', 'asnaf');

        $perAsnaf = [];
        foreach ($asnafList as $asnaf) {
            $perAsnaf[$asnaf] = (float) ($rawAsnaf[$asnaf] ?? 0);
        }

        return view('public.transparency', [
            'totalTerkumpul' => $totalTerkumpul,
            'totalTersalur' => $totalTersalur,
            'saldoAmanah' => $saldoAmanah,
            'kampanyeAktif' => Campaign::where('status', 'aktif')->count(),
            'kampanyeSelesai' => Campaign::where('status', 'selesai')->count(),
            'perKategori' => $perKategori,
            'perAsnaf' => $perAsnaf,
        ]);
    }
}
