<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LabSeeder extends Seeder
{
    public function run(): void
    {
        $waktu = now();

        $akunDemo = [
            'mahasiswa' => 'Mahasiswa Demo',
            'petugas' => 'Petugas Lab',
        ];

        foreach ($akunDemo as $role => $nama) {
            DB::table('users')->insertOrIgnore([
                'name' => $nama,
                'email' => "{$role}@example.test",
                'password' => Hash::make('DemoLab2026!'),
                'role' => $role,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
        }

        $alatDemo = [
            'Mikroskop Binokuler' => 6,
            'Multimeter Digital' => 10,
            'Neraca Digital' => 4,
        ];

        foreach ($alatDemo as $nama => $stok) {
            DB::table('alats')->insertOrIgnore([
                'nama' => $nama,
                'stok_total' => $stok,
                'stok_tersedia' => $stok,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
        }
    }
}