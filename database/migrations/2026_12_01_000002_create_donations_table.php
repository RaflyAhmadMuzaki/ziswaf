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
            // ETHICS: donatur_id dibuat nullable dengan nullOnDelete agar ketika donatur menghapus akun, relasi identitas terputus sementara catatan nominal amanah (hifz al-mal) tetap terjaga.
            $table->foreignId('donatur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('hide_amount')->default(false);
            // ETHICS: Pesan dan doa pribadi donatur disimpan terenkripsi agar tidak dapat diintip pihak yang tidak berhak (larangan tajassus).
            $table->text('pesan_doa_enc')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->string('payment_ref')->nullable()->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
