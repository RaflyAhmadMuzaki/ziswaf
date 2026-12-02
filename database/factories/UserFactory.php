<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();

        return [
            'pseudonym' => 'usr_anon_' . fake()->unique()->numerify('####'),
            'role' => 'donatur',
            'nama_enc' => fake()->name(),
            'email_enc' => $email,
            'email_hash' => User::hashEmail($email),
            'password' => static::$password ??= Hash::make('password123'),
            'status' => 'active',
            'remember_token' => Str::random(10),
        ];
    }
}
