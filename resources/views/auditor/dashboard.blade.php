@extends('layouts.backoffice', ['role' => 'auditor', 'active' => 'ringkasan'])

@section('title', 'Ringkasan Audit — AmanahZis')
@section('eyebrow', 'Security Health & Kepatuhan Privacy-By-Design')
@section('heading', 'Ringkasan Keamanan Sistem')
@section('subtitle', 'Pemantauan integritas kriptografi, kebijakan anti-tajassus, dan kepatuhan hak data pengguna.')

@section('actions')
    <x-button variant="primary" :href="route('auditor.logs.index')">
        Buka Log Aktivitas
    </x-button>
@endsection

@section('content')
    <x-toast />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card
            label="Status Kriptografi"
            value="AES-256-GCM"
            note="Argon2id & blind index aktif"
            tone="primary"
            :monospaceNote="true"
        />
        <x-stat-card
            label="Total Log Audit"
            :value="$totalLogs . ' Baris'"
            note="Rantai hash SHA-256 append-only"
            tone="privacy"
            :monospaceNote="true"
        />
        <x-stat-card
            label="Permintaan Hak Data"
            :value="$totalDataRequests . ' Permintaan'"
            :note="$totalDeletions . ' eksekusi Right to be Forgotten'"
            tone="default"
        />
    </div>

    <x-card>
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Aktivitas Audit 7 Hari Terakhir</h2>
                    <p class="text-xs text-ink-muted">Jumlah peristiwa sistem yang tercatat dalam audit trail tanpa PII.</p>
                </div>
                <span class="font-mono text-xs font-medium text-privacy">TAMPER-EVIDENT AUDIT</span>
            </div>
        </x-slot:header>

        <div class="h-72">
            <canvas id="auditor-daily-chart"></canvas>
        </div>
    </x-card>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('auditor-daily-chart');
            if (!canvas || !window.Chart) {
                return;
            }
            new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: @json($dailyLabels),
                    datasets: [{
                        label: 'Jumlah Log',
                        data: @json($dailyCounts),
                        backgroundColor: '#2C6E9B',
                        borderRadius: 8,
                        maxBarThickness: 44,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                        },
                    },
                },
            });
        });
    </script>
@endsection
