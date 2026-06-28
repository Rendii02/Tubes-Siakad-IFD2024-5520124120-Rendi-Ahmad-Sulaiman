<?php

namespace Database\Factories;

use App\Models\Matakuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matakuliah>
 */
class MatakuliahFactory extends Factory
{
    protected $model = Matakuliah::class;

    public function definition(): array
    {
        return [
            'kode_matakuliah' => $this->faker->unique()->bothify('???-##'),
            'nama_matakuliah' => $this->faker->words(3, true),
            'sks' => $this->faker->numberBetween(2, 4),
        ];
    }
}
