<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => 'required|in:Makan/Minum,Listrik/Air,Gaji,Investasi,Transportasi,Lainnya',
            'amount_limit' => 'required|numeric|min:0',
            'period' => 'required|date_format:Y-m',
        ];
    }

    public function messages(): array
    {
        return [
            'amount_limit.min' => 'Batas anggaran tidak boleh negatif',
            'category.in' => 'Kategori tidak valid',
        ];
    }
}
