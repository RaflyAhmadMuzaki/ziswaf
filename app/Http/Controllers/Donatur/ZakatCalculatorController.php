<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class ZakatCalculatorController extends Controller
{
    public function index(): View
    {
        $hargaEmasPerGram = (float) (Setting::where('key', 'harga_emas_per_gram')->value('value') ?? 1500000);
        $nominalFitrahPerJiwa = (float) (Setting::where('key', 'nominal_fitrah_per_jiwa')->value('value') ?? 45000);
        $nisabMaal = 85 * $hargaEmasPerGram;

        // ETHICS: Input kalkulator zakat tidak disimpan di server/database (data minimization) dan dihitung lokal pada browser.
        return view('donatur.kalkulator', [
            'hargaEmasPerGram' => $hargaEmasPerGram,
            'nominalFitrahPerJiwa' => $nominalFitrahPerJiwa,
            'nisabMaal' => $nisabMaal,
        ]);
    }
}
