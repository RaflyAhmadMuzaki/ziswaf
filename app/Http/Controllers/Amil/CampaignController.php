<?php

namespace App\Http\Controllers\Amil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Amil\StoreCampaignRequest;
use App\Http\Requests\Amil\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->withSum(['donations as terkumpul' => fn ($q) => $q->where('status', 'verified')], 'nominal')
            ->latest()
            ->paginate(10);

        return view('amil.campaigns.index', [
            'campaigns' => $campaigns,
        ]);
    }

    public function store(StoreCampaignRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();
        $campaign = Campaign::create([
            ...$request->validated(),
            'created_by' => $user->id,
        ]);

        $auditLogger->log($user->pseudonym, $user->role, 'create_campaign', 'campaign', $campaign->id);

        return redirect()->route('amil.campaigns.index')->with('success', 'Kampanye baru berhasil ditambahkan.');
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign, AuditLogger $auditLogger): RedirectResponse
    {
        $campaign->update($request->validated());

        $user = $request->user();
        $auditLogger->log($user->pseudonym, $user->role, 'update_campaign', 'campaign', $campaign->id);

        return redirect()->route('amil.campaigns.index')->with('success', 'Kampanye berhasil diperbarui.');
    }

    public function destroy(Request $request, Campaign $campaign, AuditLogger $auditLogger): RedirectResponse
    {
        if ($campaign->donations()->exists() || $campaign->distributions()->exists()) {
            return back()->withErrors(['campaign' => 'Kampanye yang sudah memiliki transaksi atau penyaluran tidak dapat dihapus.']);
        }

        $campaignId = $campaign->id;
        $campaign->delete();

        $user = $request->user();
        $auditLogger->log($user->pseudonym, $user->role, 'delete_campaign', 'campaign', $campaignId);

        return redirect()->route('amil.campaigns.index')->with('success', 'Kampanye berhasil dihapus.');
    }
}
