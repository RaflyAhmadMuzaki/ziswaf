@extends('layouts.backoffice', ['role' => 'amil', 'active' => 'ringkasan'])

@section('title', 'Ringkasan Amil — AmanahZis')
@section('eyebrow', 'Ringkasan Operasional Amil')
@section('heading', 'Ringkasan Penyaluran Bulan Ini')
@section('subtitle', 'Ikhtisar penghimpunan dana dan performa program ZISWAF tanpa menampilkan data pribadi donatur.')

@section('actions')
    <x-button variant="primary" :href="route('amil.distributions.index')">
        Lihat Laporan Penyaluran
    </x-button>
@endsection

@section('content')
    <x-toast />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card
            label="Total Dana Terkumpul"
            :value="'Rp ' . number_format($totalTerkumpul, 0, ',', '.')"
            note="Akumulasi donasi berstatus verified"
            tone="primary"
        />
        <x-stat-card
            label="Kampanye Aktif"
            :value="$kampanyeAktif . ' Program'"
            note="Terverifikasi sesuai prinsip syariah"
            tone="default"
        />
        <x-stat-card
            label="Dana Disalurkan"
            :value="'Rp ' . number_format($totalDisalurkan, 0, ',', '.')"
            note="Dicatat per kategori 8 asnaf"
            tone="privacy"
        />
    </div>

    <x-card>
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Tren Donasi 4 Minggu Terakhir</h2>
                    <p class="text-xs text-ink-muted">Akumulasi penghimpunan mingguan seluruh program ZISWAF.</p>
                </div>
                <span class="font-mono text-xs font-medium text-privacy">DATA AGREGAT ANONIM</span>
            </div>
        </x-slot:header>

        <div class="h-72">
            <canvas id="amil-weekly-chart"></canvas>
        </div>
    </x-card>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('amil-weekly-chart');
            if (!canvas || !window.Chart) {
                return;
            }
            new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: @json($weeklyLabels),
                    datasets: [{
                        label: 'Donasi Terverifikasi (Rp)',
                        data: @json($weeklyTotals),
                        backgroundColor: '#0F5D4A',
                        borderRadius: 8,
                        maxBarThickness: 52,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v),
                            },
                        },
                    },
                },
            });
        });
    </script>
@endsection
