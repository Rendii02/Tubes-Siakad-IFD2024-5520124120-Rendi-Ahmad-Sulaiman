<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kode_matakuliah' => 'required|string|size:8|exists:matakuliah,kode_matakuliah',
            'nidn' => 'required|string|size:10|exists:dosen,nidn',
            'kelas' => 'required|string|size:1',
            'hari' => 'required|string|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam' => 'required|date_format:H:i',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_matakuliah.required' => 'Mata kuliah harus diisi.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
            'nidn.required' => 'Dosen harus diisi.',
            'nidn.exists' => 'Dosen tidak ditemukan.',
            'kelas.required' => 'Kelas harus diisi.',
            'kelas.size' => 'Kelas harus 1 karakter.',
            'hari.required' => 'Hari harus diisi.',
            'hari.in' => 'Hari tidak valid.',
            'jam.required' => 'Jam harus diisi.',
            'jam.date_format' => 'Format jam harus HH:MM.',
        ];
    }
}
