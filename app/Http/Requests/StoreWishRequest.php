<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:3', 'max:500'],
            'emoji' => ['nullable', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Ucapan tidak boleh kosong.',
            'message.min' => 'Ucapan terlalu pendek (minimal 3 karakter).',
            'message.max' => 'Ucapan terlalu panjang (maksimal 500 karakter).',
        ];
    }
}
