<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKaderProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'komisariat_id' => 'required|exists:komisariats,id',
            'jurusan' => 'required|string|max:255',
            'pt' => 'required|string|max:255',
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'no_whatsapp' => 'nullable|string|max:20',
            'alamat_malang' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'komisariat_id.required' => 'Komisariat wajib dipilih.',
            'komisariat_id.exists' => 'Komisariat yang dipilih tidak valid.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'pt.required' => 'Perguruan tinggi wajib diisi.',
            'golongan_darah.in' => 'Golongan darah tidak valid.',
            'no_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
        ];
    }
}