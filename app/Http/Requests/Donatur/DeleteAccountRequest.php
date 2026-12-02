<?php

namespace App\Http\Requests\Donatur;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'donatur';
    }

    public function rules(): array
    {
        return [
            'konfirmasi' => ['required', 'string', 'in:HAPUS'],
        ];
    }

    public function messages(): array
    {
        return [
            'konfirmasi.required' => 'Ketik HAPUS untuk mengonfirmasi penghapusan akun.',
            'konfirmasi.in' => 'Teks konfirmasi harus persis bertuliskan HAPUS.',
        ];
    }
}
