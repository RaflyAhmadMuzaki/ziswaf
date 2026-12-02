<?php

namespace App\Http\Controllers\Amil;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalTerkumpul = (float) Donation::where('status', 'verified')->sum('nominal');
        $kampanyeAktif = Campaign::where('status', 'aktif')->count();
        $totalDisalurkan = (float) Distribution::sum('nominal');

        $weeklyLabels = [];
        $weeklyTotals = [];
        for ($i = 3; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end = Carbon::now()->subWeeks($i)->endOfWeek();
            $weeklyLabels[] = 'Minggu ' . (4 - $i);
            $weeklyTotals[] = (float) Donation::where('status', 'verified')
                ->whereBetween('created_at', [$start, $end])
                ->sum('nominal');
        }

        return view('amil.dashboard', [
            'totalTerkumpul' => $totalTerkumpul,
            'kampanyeAktif' => $kampanyeAktif,
            'totalDisalurkan' => $totalDisalurkan,
            'weeklyLabels' => $weeklyLabels,
            'weeklyTotals' => $weeklyTotals,
        ]);
    }
}
