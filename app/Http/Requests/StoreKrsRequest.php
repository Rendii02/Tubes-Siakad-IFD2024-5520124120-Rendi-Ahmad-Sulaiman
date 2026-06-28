<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'kode_matakuliah' => [
                'required',
                'string',
                'size:8',
                'exists:matakuliah,kode_matakuliah',
                function ($attribute, $value, $fail) {
                    $npm = $this->user()->npm;
                    $exists = \App\Models\Krs::where('npm', $npm)
                        ->where('kode_matakuliah', $value)
                        ->exists();
                    
                    if ($exists) {
                        $fail('Anda sudah mengambil mata kuliah ini.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Mata kuliah harus diisi.',
            'kode_matakuliah.size' => 'Kode mata kuliah tidak valid.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
        ];
    }
}
