<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DataRequest;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalLogs = AuditLog::count();
        $totalDataRequests = DataRequest::count();
        $totalDeletions = DataRequest::where('jenis', 'hapus')->count();

        $dailyLabels = [];
        $dailyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $dailyLabels[] = $day->format('d M');
            $dailyCounts[] = AuditLog::whereDate('created_at', $day->toDateString())->count();
        }

        return view('auditor.dashboard', [
            'totalLogs' => $totalLogs,
            'totalDataRequests' => $totalDataRequests,
            'totalDeletions' => $totalDeletions,
            'dailyLabels' => $dailyLabels,
            'dailyCounts' => $dailyCounts,
        ]);
    }
}
