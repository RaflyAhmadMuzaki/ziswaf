<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->restrictOnDelete();
            // ETHICS: donatur_id bersifat nullable dengan nullOnDelete agar saat akun dihapus, identitas terputus sementara catatan nominal amanah (hifz al-mal, QS An-Nisa:58 [VERIFIKASI TIM]) tetap utuh.
            $table->foreignId('donatur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('hide_amount')->default(false);
            // ETHICS: Pesan dan doa pribadi donatur disimpan terenkripsi agar hanya dapat dibaca amil penyalur yang berwenang (larangan tajassus).
            $table->text('pesan_doa_enc')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->string('payment_ref')->nullable()->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('alasan_tolak')->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
            $table->index(['donatur_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
