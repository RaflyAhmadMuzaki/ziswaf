<?php

namespace App\Http\Requests\Donatur;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'donatur';
    }

    public function rules(): array
    {
        return [
            'campaign_id' => [
                'required',
                'integer',
                Rule::exists('campaigns', 'id')->where('status', 'aktif'),
            ],
            'nominal' => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'is_anonymous' => ['nullable', 'boolean'],
            'hide_amount' => ['nullable', 'boolean'],
            'pesan_doa' => ['nullable', 'string', 'max:500'],
            // ETHICS: Persetujuan amanah data wajib dicentang sebelum transaksi donasi dicatat.
            'persetujuan_amanah' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'campaign_id.required' => 'Program kampanye wajib dipilih.',
            'campaign_id.exists' => 'Kampanye tidak ditemukan atau sudah tidak aktif.',
            'nominal.required' => 'Nominal donasi wajib diisi.',
            'nominal.numeric' => 'Nominal donasi harus berupa angka.',
            'nominal.min' => 'Minimal donasi Rp 10.000.',
            'persetujuan_amanah.accepted' => 'Persetujuan amanah data wajib dicentang.',
        ];
    }
}
