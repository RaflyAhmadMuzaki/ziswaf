<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->restrictOnDelete();
            $table->foreignId('amil_id')->constrained('users')->restrictOnDelete();
            $table->decimal('nominal', 15, 2);
            // ETHICS: Hanya kategori 8 asnaf yang dicatat tanpa data pribadi penerima manfaat untuk menjaga kehormatan mustahik (hifz al-irdh, hifz al-nafs, data minimization, larangan tajassus).
            $table->enum('asnaf', ['fakir', 'miskin', 'amil', 'muallaf', 'riqab', 'gharim', 'fisabilillah', 'ibnu_sabil'])->index();
            $table->date('tanggal')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
