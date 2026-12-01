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
            // ETHICS: Penyaluran hanya mencatat kategori asnaf tanpa data pribadi mustahik (nama, NIK, alamat, atau foto) untuk menjaga kehormatan penerima dan mencegah tajassus.
            $table->string('asnaf', 100)->index();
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
