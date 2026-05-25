<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:income,expense',
            'category' => 'required|in:Makan/Minum,Listrik/Air,Gaji,Investasi,Transportasi,Lainnya',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:100',
            'transaction_date' => 'required|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'Jumlah harus lebih dari 0',
            'description.max' => 'Catatan maksimal 100 karakter',
            'category.in' => 'Kategori tidak valid',
            'type.in' => 'Tipe transaksi tidak valid',
        ];
    }
}
