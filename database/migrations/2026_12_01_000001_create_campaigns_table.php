<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('kategori', ['zakat', 'sedekah', 'wakaf'])->index();
            $table->text('deskripsi');
            $table->decimal('target_dana', 15, 2);
            $table->enum('status', ['aktif', 'selesai', 'draf'])->default('aktif')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
