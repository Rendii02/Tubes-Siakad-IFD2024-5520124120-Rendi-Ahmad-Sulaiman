<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        $dosen = Dosen::inRandomOrder()->first();
        
        return [
            'npm' => $this->faker->unique()->numerify('##########'),
            'nidn' => $dosen?->nidn,
            'nama' => $this->faker->name(),
        ];
    }
}
