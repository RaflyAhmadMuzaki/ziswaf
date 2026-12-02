<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_requests', function (Blueprint $table) {
            $table->id();
            // ETHICS: user_id nullable dengan nullOnDelete menjaga jejak kepatuhan ekspor/hapus data setelah identitas pengguna dihapus.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('jenis', ['ekspor', 'hapus'])->index();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamp('requested_at');
            $table->timestamp('processed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_requests');
    }
};
