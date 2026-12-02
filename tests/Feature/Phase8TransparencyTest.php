<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase8TransparencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_transparency_report_shows_aggregates_without_pii(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create([
            'role' => 'donatur',
            'nama_enc' => 'Nama Donatur Rahasia',
            'email_enc' => 'rahasia@amanah.id',
        ]);

        $campaign = Campaign::create([
            'judul' => 'Zakat Produktif',
            'kategori' => 'zakat',
            'deskripsi' => 'Modal usaha dhuafa',
            'target_dana' => 10000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 2000000,
            'is_anonymous' => false,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Doa sangat pribadi donatur',
            'status' => 'verified',
            'payment_ref' => 'AMN-8001',
        ]);

        Distribution::create([
            'campaign_id' => $campaign->id,
            'amil_id' => $amil->id,
            'nominal' => 750000,
            'asnaf' => 'miskin',
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Bantuan modal usaha',
        ]);

        $this->get('/laporan-transparansi')
            ->assertOk()
            ->assertSee('2.000.000')
            ->assertSee('750.000')
            ->assertSee('1.250.000')
            ->assertDontSee('Nama Donatur Rahasia')
            ->assertDontSee('rahasia@amanah.id')
            ->assertDontSee('Doa sangat pribadi donatur');
    }

    public function test_ethics_mapping_documentation_references_valid_files_with_ethics_comments(): void
    {
        $mappingPath = base_path('docs/ETHICS_MAPPING.md');
        $this->assertFileExists($mappingPath);

        $content = file_get_contents($mappingPath);
        $this->assertStringContainsString('[VERIFIKASI TIM]', $content);
        $this->assertStringContainsString('// ETHICS:', $content);

        preg_match_all('/`((?:app|config|database)\/[A-Za-z0-9_\/\.\-]+)`/', $content, $matches);
        $this->assertNotEmpty($matches[1]);

        foreach (array_unique($matches[1]) as $relativePath) {
            $fullPath = base_path($relativePath);
            $this->assertFileExists($fullPath, "Referenced file {$relativePath} does not exist.");
            $this->assertStringContainsString(
                '// ETHICS:',
                file_get_contents($fullPath),
                "Referenced file {$relativePath} is missing // ETHICS: comment."
            );
        }
    }
}
