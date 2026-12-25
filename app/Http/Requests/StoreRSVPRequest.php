<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRSVPRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Otorisasi sudah dihandle oleh middleware dan controller
    }

    public function rules(): array
    {
        return [
            'attendance' => ['required', Rule::in(['hadir', 'tidak_hadir'])],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'attendance.required' => 'Harap pilih konfirmasi kehadiran Anda.',
            'attendance.in' => 'Pilihan kehadiran tidak valid.',
            'guest_count.integer' => 'Jumlah tamu harus berupa angka.',
            'message.max' => 'Pesan tidak boleh lebih dari 500 karakter.',
        ];
    }
}
