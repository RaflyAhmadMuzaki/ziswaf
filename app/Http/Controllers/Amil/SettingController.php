<?php

namespace App\Http\Controllers\Amil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Amil\UpdateSettingsRequest;
use App\Models\Setting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $hargaEmasPerGram = (float) (Setting::where('key', 'harga_emas_per_gram')->value('value') ?? 1500000);
        $nominalFitrahPerJiwa = (float) (Setting::where('key', 'nominal_fitrah_per_jiwa')->value('value') ?? 45000);
        $nisabMaal = 85 * $hargaEmasPerGram;

        return view('amil.settings.edit', [
            'hargaEmasPerGram' => $hargaEmasPerGram,
            'nominalFitrahPerJiwa' => $nominalFitrahPerJiwa,
            'nisabMaal' => $nisabMaal,
        ]);
    }

    public function update(UpdateSettingsRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();
        $hargaEmas = (float) $request->input('harga_emas_per_gram');
        $fitrah = (float) $request->input('nominal_fitrah_per_jiwa');
        $nisab = 85 * $hargaEmas;

        foreach ([
            'harga_emas_per_gram' => (string) $hargaEmas,
            'nominal_fitrah_per_jiwa' => (string) $fitrah,
            'nisab_maal' => (string) $nisab,
        ] as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'updated_by' => $user->id]
            );
        }

        $auditLogger->log($user->pseudonym, $user->role, 'update_settings', 'setting', 'zakat_parameters');

        return redirect()->route('amil.settings.edit')->with('success', 'Pengaturan nisab, harga emas, dan fitrah berhasil diperbarui.');
    }
}
