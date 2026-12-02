<?php

namespace Tests\Feature;

use Tests\TestCase;

class Phase3DesignSystemTest extends TestCase
{
    public function test_dev_komponen_returns_404_when_app_env_is_not_local(): void
    {
        $this->assertFalse(app()->environment('local'));
        $this->get('/dev/komponen')->assertNotFound();
    }

    public function test_dev_komponen_view_renders_all_design_system_components(): void
    {
        $html = view('dev.components')->render();

        $this->assertStringContainsString('AmanahZis', $html);
        $this->assertStringContainsString('AES-256-GCM', $html);
        $this->assertStringContainsString('Ekspor Data (JSON)', $html);
        $this->assertStringContainsString('Stat Card (Back-Office)', $html);
        $this->assertStringContainsString('Role: Amil Penyalur', $html);
        $this->assertStringContainsString('Belum ada riwayat donasi', $html);
    }

    public function test_backoffice_layout_renders_amil_and_auditor_role_badges(): void
    {
        $amilHtml = view('layouts.backoffice', ['role' => 'amil', 'active' => 'ringkasan'])->render();
        $this->assertStringContainsString('ANTI-TAJASSUS RBAC', $amilHtml);
        $this->assertStringContainsString('Role: Amil Penyalur', $amilHtml);
        $this->assertStringContainsString('Laporan Penyaluran', $amilHtml);

        $auditorHtml = view('layouts.backoffice', ['role' => 'auditor', 'active' => 'audit-logs'])->render();
        $this->assertStringContainsString('IMMUTABLE AUDIT', $auditorHtml);
        $this->assertStringContainsString('Role: Auditor Sistem', $auditorHtml);
        $this->assertStringContainsString('Manajemen Staf', $auditorHtml);
    }
}
