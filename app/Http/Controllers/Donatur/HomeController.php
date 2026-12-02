<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = $request->string('kategori', 'semua')->toString();
        if (! in_array($kategori, ['semua', 'zakat', 'sedekah', 'wakaf'], true)) {
            $kategori = 'semua';
        }

        $campaigns = Campaign::query()
            ->where('status', 'aktif')
            ->when($kategori !== 'semua', fn ($q) => $q->where('kategori', $kategori))
            ->withSum(['donations as terkumpul' => fn ($q) => $q->where('status', 'verified')], 'nominal')
            ->latest()
            ->get();

        // ETHICS: Feed publik hanya mengambil transaksi terverifikasi dan menyamarkan identitas/nominal sesuai preferensi privasi donatur (larangan tajassus).
        $recentDonations = Donation::query()
            ->where('status', 'verified')
            ->with(['campaign:id,judul,kategori', 'donatur:id,nama_enc'])
            ->latest()
            ->limit(5)
            ->get();

        return view('donatur.beranda', [
            'kategori' => $kategori,
            'campaigns' => $campaigns,
            'recentDonations' => $recentDonations,
        ]);
    }
}
