<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // ETHICS: Audit log memakai actor_pseudonym tanpa identitas pribadi plaintext untuk menyeimbangkan akuntabilitas amanah (QS An-Nisa:58 [VERIFIKASI TIM]) dan larangan tajassus.
            $table->string('actor_pseudonym', 50)->index();
            $table->string('actor_role', 30)->index();
            $table->string('aksi', 100)->index();
            $table->string('resource_type', 100);
            $table->string('resource_id', 100)->nullable();
            // ETHICS: created_at diisi eksplisit oleh aplikasi tanpa default DB agar ikut dalam hash kanonik dan audit_logs tetap append-only tanpa updated_at.
            $table->timestamp('created_at')->index();
            $table->char('prev_hash', 64)->nullable();
            $table->char('hash', 64)->unique();

            $table->index(['resource_type', 'resource_id']);
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            // ETHICS: Trigger database memblokir UPDATE dan DELETE agar riwayat audit tidak dapat dimanipulasi oleh siapa pun (amanah & tamper-evident).
            DB::unprepared("
                CREATE TRIGGER audit_logs_prevent_update
                BEFORE UPDATE ON audit_logs
                FOR EACH ROW
                BEGIN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_logs bersifat append-only';
                END
            ");

            DB::unprepared("
                CREATE TRIGGER audit_logs_prevent_delete
                BEFORE DELETE ON audit_logs
                FOR EACH ROW
                BEGIN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_logs bersifat append-only';
                END
            ");
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS audit_logs_prevent_update');
            DB::unprepared('DROP TRIGGER IF EXISTS audit_logs_prevent_delete');
        }

        Schema::dropIfExists('audit_logs');
    }
};
