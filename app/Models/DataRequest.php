<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataRequest extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        // ETHICS: user_id nullable memungkinkan arsip permintaan ekspor/hapus tetap tercatat setelah akun dianonimkan.
        'user_id',
        'jenis',
        'status',
        'requested_at',
        'processed_at',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
