<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DataRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $tanggal = $request->string('tanggal')->toString();
        $aktor = trim($request->string('aktor')->toString());
        $aksi = trim($request->string('aksi')->toString());

        // ETHICS: Auditor hanya melihat actor_pseudonym dan metadata aksi tanpa identitas pribadi donatur (larangan tajassus).
        $logs = AuditLog::query()
            ->when($tanggal !== '', fn ($q) => $q->whereDate('created_at', $tanggal))
            ->when($aktor !== '', fn ($q) => $q->where('actor_pseudonym', 'like', '%' . $aktor . '%'))
            ->when($aksi !== '', fn ($q) => $q->where('aksi', $aksi))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $availableActions = AuditLog::query()
            ->select('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi');

        return view('auditor.logs.index', [
            'logs' => $logs,
            'availableActions' => $availableActions,
            'totalLogs' => AuditLog::count(),
            'totalExports' => DataRequest::where('jenis', 'ekspor')->count(),
            'totalDeletes' => DataRequest::where('jenis', 'hapus')->count(),
            'filters' => [
                'tanggal' => $tanggal,
                'aktor' => $aktor,
                'aksi' => $aksi,
            ],
        ]);
    }

    public function verify(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $corrupted = $auditLogger->verifyChain();
        $user = $request->user();

        $auditLogger->log(
            $user->pseudonym,
            $user->role,
            'verify_audit_chain',
            'audit_log',
            $corrupted ? (string) $corrupted->id : 'intact'
        );

        if ($corrupted !== null) {
            return back()->with('chain_error', 'Integritas rantai SHA-256 terputus pada log ID #' . $corrupted->id . '.');
        }

        return back()->with('success', 'Verifikasi berhasil: seluruh rantai SHA-256 audit log utuh dan tidak dimanipulasi.');
    }
}
