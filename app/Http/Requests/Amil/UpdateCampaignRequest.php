<?php

namespace App\Http\Requests\Amil;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'amil';
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'min:3', 'max:255'],
            'kategori' => ['required', 'string', 'in:zakat,sedekah,wakaf'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'target_dana' => ['required', 'numeric', 'min:100000', 'max:100000000000'],
            'status' => ['required', 'string', 'in:aktif,selesai,draf'],
        ];
    }
}
