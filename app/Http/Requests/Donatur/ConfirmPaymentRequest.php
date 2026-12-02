<?php

namespace App\Http\Requests\Donatur;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'donatur';
    }

    public function rules(): array
    {
        return [
            'metode' => ['required', 'string', 'in:QRIS,Virtual Account,Transfer Bank'],
        ];
    }
}
