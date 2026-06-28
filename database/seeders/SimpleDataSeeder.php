<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SimpleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('PRAGMA foreign_keys=OFF');

        // Insert Dosen
        DB::table('dosen')->insert([
            ['nidn' => '1234567890', 'nama' => 'Dr. Ahmad Wijaya', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1234567891', 'nama' => 'Dr. Budi Santoso', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1234567892', 'nama' => 'Dr. Citra Dewi', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1234567893', 'nama' => 'Dr. Didik Harahap', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1234567894', 'nama' => 'Dr. Eka Putri', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert Matakuliah (kode 8 karakter)
        DB::table('matakuliah')->insert([
            ['kode_matakuliah' => 'IF000101', 'nama_matakuliah' => 'Algoritma Pemrograman', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000102', 'nama_matakuliah' => 'Struktur Data', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000103', 'nama_matakuliah' => 'Basis Data', 'sks' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000104', 'nama_matakuliah' => 'Web Programming', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000105', 'nama_matakuliah' => 'Sistem Operasi', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000106', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000107', 'nama_matakuliah' => 'Kecerdasan Buatan', 'sks' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000108', 'nama_matakuliah' => 'Pemodelan Perangkat Lunak', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert Mahasiswa
        DB::table('mahasiswa')->insert([
            ['npm' => '2021001001', 'nidn' => '1234567890', 'nama' => 'Adi Pratama', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001002', 'nidn' => '1234567891', 'nama' => 'Bella Kusuma', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001003', 'nidn' => '1234567892', 'nama' => 'Citra Mega', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001004', 'nidn' => '1234567893', 'nama' => 'Dodi Hermawan', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001005', 'nidn' => '1234567894', 'nama' => 'Eka Suryana', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001006', 'nidn' => '1234567890', 'nama' => 'Faisal Rahman', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001007', 'nidn' => '1234567891', 'nama' => 'Gina Suryani', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001008', 'nidn' => '1234567892', 'nama' => 'Hendra Wijaya', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001009', 'nidn' => '1234567893', 'nama' => 'Intan Cahya', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001010', 'nidn' => '1234567894', 'nama' => 'Joko Susanto', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert Jadwal (jam format H:i)
        DB::table('jadwal')->insert([
            ['kode_matakuliah' => 'IF000101', 'nidn' => '1234567890', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '09:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000102', 'nidn' => '1234567891', 'kelas' => 'B', 'hari' => 'Selasa', 'jam' => '10:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000103', 'nidn' => '1234567892', 'kelas' => 'A', 'hari' => 'Rabu', 'jam' => '13:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000104', 'nidn' => '1234567893', 'kelas' => 'C', 'hari' => 'Kamis', 'jam' => '14:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000105', 'nidn' => '1234567894', 'kelas' => 'B', 'hari' => 'Jumat', 'jam' => '08:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000106', 'nidn' => '1234567890', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '11:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000107', 'nidn' => '1234567891', 'kelas' => 'B', 'hari' => 'Selasa', 'jam' => '14:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF000108', 'nidn' => '1234567892', 'kelas' => 'C', 'hari' => 'Rabu', 'jam' => '15:00', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert KRS
        $krsData = [
            ['npm' => '2021001001', 'kode_matakuliah' => 'IF000101', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001001', 'kode_matakuliah' => 'IF000102', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001001', 'kode_matakuliah' => 'IF000103', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001002', 'kode_matakuliah' => 'IF000101', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001002', 'kode_matakuliah' => 'IF000104', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001003', 'kode_matakuliah' => 'IF000102', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001003', 'kode_matakuliah' => 'IF000105', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001004', 'kode_matakuliah' => 'IF000103', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001005', 'kode_matakuliah' => 'IF000104', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2021001005', 'kode_matakuliah' => 'IF000106', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('krs')->insert($krsData);

        // Insert Users
        DB::table('users')->insert([
            [
                'name' => 'Administrator',
                'email' => 'admin@siakad.local',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'npm' => null,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adi Pratama',
                'email' => 'mahasiswa@siakad.local',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'npm' => '2021001001',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Re-enable foreign key checks
        DB::statement('PRAGMA foreign_keys=ON');
    }
}
