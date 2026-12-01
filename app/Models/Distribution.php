<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'amil_id',
        'nominal',
        // ETHICS: Hanya kategori asnaf yang disimpan tanpa data pribadi penerima manfaat untuk menjaga kehormatan mustahik (hifz al-irdh) dan menghindari tajassus.
        'asnaf',
        'tanggal',
        'keterangan',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function amil(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amil_id');
    }
}
