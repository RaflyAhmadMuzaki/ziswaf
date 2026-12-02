<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        // ETHICS: donatur_id bersifat nullable agar saat akun dihapus (Right to be Forgotten), relasi dilepas tanpa menghapus catatan nominal zakat/sedekah.
        'donatur_id',
        'nominal',
        'is_anonymous',
        'hide_amount',
        'pesan_doa_enc',
        'status',
        'payment_ref',
        'verified_by',
        'alasan_tolak',
    ];

    // ETHICS: Ciphertext pesan doa dan ID donatur disembunyikan dari serialisasi default untuk melindungi kerahasiaan niat dan identitas donatur (larangan tajassus).
    protected $hidden = [
        'donatur_id',
        'pesan_doa_enc',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'is_anonymous' => 'boolean',
            'hide_amount' => 'boolean',
            // ETHICS: Pesan doa dienkripsi otomatis memakai AES-256-GCM sehingga hanya amil berwenang yang dapat mendekripsinya.
            'pesan_doa_enc' => 'encrypted',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function donatur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donatur_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
