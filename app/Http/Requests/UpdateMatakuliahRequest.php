<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMatakuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $matakuliah = $this->route('matakuliah');
        $ignoreId = $matakuliah instanceof \App\Models\Matakuliah ? $matakuliah->kode_matakuliah : $matakuliah;

        return [
            'kode_matakuliah' => 'required|string|size:8|unique:matakuliah,kode_matakuliah,' . $ignoreId,
            'nama_matakuliah' => 'required|string|max:50',
            'sks' => 'required|integer|min:1|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Kode mata kuliah harus diisi.',
            'kode_matakuliah.size' => 'Kode mata kuliah harus tepat 8 karakter.',
            'kode_matakuliah.unique' => 'Kode mata kuliah sudah terdaftar.',
            'nama_matakuliah.required' => 'Nama mata kuliah harus diisi.',
            'nama_matakuliah.max' => 'Nama mata kuliah maksimal 50 karakter.',
            'sks.required' => 'SKS harus diisi.',
            'sks.integer' => 'SKS harus berupa angka.',
            'sks.min' => 'SKS minimal 1.',
            'sks.max' => 'SKS maksimal 10.',
        ];
    }
}
