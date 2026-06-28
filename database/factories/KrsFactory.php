<?php

namespace Database\Factories;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Krs>
 */
class KrsFactory extends Factory
{
    protected $model = Krs::class;

    public function definition(): array
    {
        return [
            'npm' => Mahasiswa::inRandomOrder()->first()?->npm,
            'kode_matakuliah' => Matakuliah::inRandomOrder()->first()?->kode_matakuliah,
        ];
    }
}
