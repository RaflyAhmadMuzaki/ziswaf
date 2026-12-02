<?php

namespace App\Http\Requests\Amil;

use Illuminate\Foundation\Http\FormRequest;

class RejectDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'amil';
    }

    public function rules(): array
    {
        return [
            'alasan_tolak' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi.',
            'alasan_tolak.min' => 'Alasan penolakan minimal 5 karakter.',
        ];
    }
}
