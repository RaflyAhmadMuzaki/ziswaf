<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // ETHICS: Audit log mencatat actor_pseudonym (bukan nama/email asli) untuk pengawasan amanah tanpa melanggar privasi individu (larangan tajassus).
            $table->string('actor_pseudonym', 50)->index();
            $table->string('actor_role', 30)->index();
            $table->string('aksi', 100)->index();
            $table->string('resource_type', 100);
            $table->string('resource_id', 100)->nullable();
            // ETHICS: Tabel bersifat append-only (tanpa updated_at) dengan rantai hash prev_hash/hash agar jejak audit tidak dapat dimanipulasi diam-diam.
            $table->timestamp('created_at')->useCurrent()->index();
            $table->char('prev_hash', 64)->nullable();
            $table->char('hash', 64)->unique();

            $table->index(['resource_type', 'resource_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
