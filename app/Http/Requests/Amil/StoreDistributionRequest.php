<?php

namespace App\Http\Requests\Amil;

use Illuminate\Foundation\Http\FormRequest;

class StoreDistributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'amil';
    }

    public function rules(): array
    {
        return [
            'campaign_id' => ['required', 'integer', 'exists:campaigns,id'],
            'nominal' => ['required', 'numeric', 'min:10000', 'max:100000000000'],
            // ETHICS: Penyaluran hanya menerima kategori 8 asnaf tanpa input identitas pribadi mustahik (data minimization & hifz al-irdh).
            'asnaf' => ['required', 'string', 'in:fakir,miskin,amil,muallaf,riqab,gharim,fisabilillah,ibnu_sabil'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
