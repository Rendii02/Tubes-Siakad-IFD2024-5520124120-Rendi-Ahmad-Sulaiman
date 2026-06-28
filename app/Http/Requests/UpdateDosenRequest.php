<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $dosen = $this->route('dosen');
        $ignoreId = $dosen instanceof \App\Models\Dosen ? $dosen->nidn : $dosen;

        return [
            'nidn' => 'required|string|size:10|unique:dosen,nidn,' . $ignoreId,
            'nama' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nidn.required' => 'NIDN harus diisi.',
            'nidn.size' => 'NIDN harus tepat 10 karakter.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
        ];
    }
}
