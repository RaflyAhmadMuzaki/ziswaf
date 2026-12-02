<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            // ETHICS: Kata sandi minimal 10 karakter untuk melindungi akses akun dan data terenkripsi donatur.
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            // ETHICS: Persetujuan eksplisit pengolahan data dasar wajib sebelum menyimpan identitas terenkripsi (amanah & data minimization).
            'persetujuan_data' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 10 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'persetujuan_data.accepted' => 'Persetujuan pengolahan data dasar wajib dicentang.',
        ];
    }
}
