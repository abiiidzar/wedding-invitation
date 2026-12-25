<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Hanya admin yang bisa akses route ini
    }

    public function rules(): array
    {
        return [
            'invitation_id' => ['required', 'exists:invitations,id'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'], // Maks 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'File belum dipilih.',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ];
    }
}
