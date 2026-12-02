<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use RuntimeException;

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
        'password',
        'status',
        'anonymized_at',
    ];

    // ETHICS: Kolom password, remember_token, blind index, dan ciphertext identitas disembunyikan dari serialisasi default untuk mencegah kebocoran PII.
    protected $hidden = [
        'password',
        'remember_token',
        'email_hash',
        'nama_enc',
        'email_enc',
    ];

    protected function casts(): array
    {
        return [
            // ETHICS: Enkripsi level field menggunakan cipher AES-256-GCM melalui cast Eloquent agar data identitas tetap aman di database.
            'nama_enc' => 'encrypted',
            'email_enc' => 'encrypted',
            'password' => 'hashed',
            'anonymized_at' => 'datetime',
        ];
    }

    public static function hashEmail(string $email): string
    {
        $key = (string) config('app.blind_index_key');
        if ($key === '') {
            throw new RuntimeException('BLIND_INDEX_KEY is not configured.');
        }

        $decodedKey = str_starts_with($key, 'base64:')
            ? base64_decode(substr($key, 7), true)
            : base64_decode($key, true);
        $secret = ($decodedKey !== false && $decodedKey !== '') ? $decodedKey : $key;

        // ETHICS: Normalisasi email sebelum HMAC-SHA256 dengan kunci terpisah memungkinkan pencarian login tanpa ekspos plaintext.
        return hash_hmac('sha256', mb_strtolower(trim($email)), $secret);
    }

    public static function findByEmail(string $email): ?self
    {
        return static::where('email_hash', static::hashEmail($email))->first();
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

    public function updatedSettings(): HasMany
    {
        return $this->hasMany(Setting::class, 'updated_by');
    }
}
