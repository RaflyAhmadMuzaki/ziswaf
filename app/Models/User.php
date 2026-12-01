<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'pseudonym',
        'role',
        'nama_enc',
        'email_enc',
        // ETHICS: email_hash adalah blind index HMAC-SHA256 untuk autentikasi tanpa menyimpan email plaintext.
        'email_hash',
        'password_hash',
        'status',
        'anonymized_at',
    ];

    // ETHICS: Kolom password, blind index, dan ciphertext identitas disembunyikan dari serialisasi default untuk mencegah kebocoran PII.
    protected $hidden = [
        'password_hash',
        'email_hash',
        'nama_enc',
        'email_enc',
    ];

    protected function casts(): array
    {
        return [
            'anonymized_at' => 'datetime',
            'password_hash' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'created_by');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'donatur_id');
    }

    public function verifiedDonations(): HasMany
    {
        return $this->hasMany(Donation::class, 'verified_by');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'amil_id');
    }

    public function dataRequests(): HasMany
    {
        return $this->hasMany(DataRequest::class, 'user_id');
    }
}
