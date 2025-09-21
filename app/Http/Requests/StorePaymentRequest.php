<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // WAJIB
            'payment_method'     => ['required', 'string', 'max:100'],
            'customer_bank_name' => ['required', 'string', 'max:255'],

            // Opsional identitas bank
            'customer_bank_account'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'customer_bank_number'    => ['sometimes', 'nullable', 'string', 'max:255'],

            // Opsional identitas paket (umumnya dari session)
            'product_id'                => ['sometimes', 'integer', 'exists:products,id'],
            'product_package_id'        => ['sometimes', 'integer', 'exists:product_packages,id'],
            'product_package_detail_id' => ['sometimes', 'integer', 'exists:product_package_details,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required'  => 'Metode pembayaran wajib dipilih.',
            'customer_bank_name.required' => 'Nama bank/kanal pembayaran wajib diisi.',
        ];
    }
}
