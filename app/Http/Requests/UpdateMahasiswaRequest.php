<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa');
        $ignoreId = $mahasiswa instanceof \App\Models\Mahasiswa ? $mahasiswa->npm : $mahasiswa;

        return [
            'npm' => 'required|string|size:10|unique:mahasiswa,npm,' . $ignoreId,
            'nidn' => 'nullable|string|size:10|exists:dosen,nidn',
            'nama' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'npm.required' => 'NPM harus diisi.',
            'npm.size' => 'NPM harus tepat 10 karakter.',
            'npm.unique' => 'NPM sudah terdaftar.',
            'nidn.size' => 'NIDN harus tepat 10 karakter.',
            'nidn.exists' => 'NIDN tidak ditemukan.',
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
        ];
    }
}
