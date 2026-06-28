<?php

namespace Database\Factories;

use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jadwal>
 */
class JadwalFactory extends Factory
{
    protected $model = Jadwal::class;

    public function definition(): array
    {
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $matakuliah = Matakuliah::inRandomOrder()->first();
        $dosen = Dosen::inRandomOrder()->first();
        
        return [
            'kode_matakuliah' => $matakuliah?->kode_matakuliah ?? 'DUM-01',
            'nidn' => $dosen?->nidn ?? '0000000000',
            'kelas' => $this->faker->randomElement(['A', 'B', 'C']),
            'hari' => $this->faker->randomElement($hari),
            'jam' => $this->faker->dateTimeBetween('09:00', '16:00'),
        ];
    }
}
