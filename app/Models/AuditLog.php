<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditLog extends Model
{
    // ETHICS: Audit log bersifat append-only (tanpa updated_at) untuk menjamin integritas bukti amanah.
    public const UPDATED_AT = null;

    protected $fillable = [
        // ETHICS: Pencatatan memakai pseudonym pelaku, bukan identitas asli, guna menyeimbangkan pengawasan auditor dan larangan tajassus.
        'actor_pseudonym',
        'actor_role',
        'aksi',
        'resource_type',
        'resource_id',
        'created_at',
        'prev_hash',
        'hash',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // ETHICS: Pembaruan dan penghapusan audit log diblokir di level model agar jejak audit tetap append-only dan tahan manipulasi.
        static::updating(function (): bool {
            throw new LogicException('Audit logs are append-only and cannot be updated.');
        });

        static::deleting(function (): bool {
            throw new LogicException('Audit logs are append-only and cannot be deleted.');
        });
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_pseudonym', 'pseudonym');
    }
}
