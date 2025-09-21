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
            // Semua opsional. Jika diunggah, harus gambar valid.
            'proof'                => ['sometimes', 'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'customer_bank_name'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'customer_bank_account' => ['sometimes', 'nullable', 'string', 'max:255'],
            'customer_bank_number' => ['sometimes', 'nullable', 'string', 'max:255'],

            // Opsional identitas paket (umumnya kita baca dari session)
            'product_id'                => ['sometimes', 'integer', 'exists:products,id'],
            'product_package_id'        => ['sometimes', 'integer', 'exists:product_packages,id'],
            'product_package_detail_id' => ['sometimes', 'integer', 'exists:product_package_details,id'],

            // Opsional channel pembayaran
            'payment_method'       => ['sometimes', 'nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'proof.image' => 'File bukti harus berupa gambar.',
            'proof.mimes' => 'Bukti hanya mendukung: jpg, jpeg, png, webp, gif.',
        ];
    }
}
