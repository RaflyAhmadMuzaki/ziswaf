<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // ETHICS: Pseudonym unik (usr_anon_NNNN) dipakai pada audit log dan aktivitas publik agar identitas asli tidak terekspos (larangan tajassus).
            $table->string('pseudonym', 50)->unique();
            $table->enum('role', ['donatur', 'amil', 'auditor'])->default('donatur')->index();
            // ETHICS: Data minimal tanpa kolom NIK dan identitas nama/email disimpan sebagai ciphertext terenkripsi (data minimization & hifz al-irdh).
            $table->text('nama_enc')->nullable();
            $table->text('email_enc')->nullable();
            // ETHICS: Blind index HMAC-SHA256 memungkinkan pencarian login tanpa menyimpan atau mengindeks email plaintext di database.
            $table->char('email_hash', 64)->nullable()->unique();
            $table->string('password');
            $table->string('status', 30)->default('active')->index();
            $table->rememberToken();
            $table->timestamps();
            // ETHICS: Penanda waktu anonimisasi mendukung hak penghapusan identitas (Right to be Forgotten).
            $table->timestamp('anonymized_at')->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
