<?php

namespace App\Http\Requests\Amil;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'amil';
    }

    public function rules(): array
    {
        return [
            'harga_emas_per_gram' => ['required', 'numeric', 'min:100000', 'max:100000000'],
            'nominal_fitrah_per_jiwa' => ['required', 'numeric', 'min:10000', 'max:10000000'],
        ];
    }
}
