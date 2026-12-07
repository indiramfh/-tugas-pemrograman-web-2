<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'nip' => '199801012023011001',
                'nama' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'telepon' => '081234567890',
                'jabatan' => 'Staff HRD',
                'departemen_id' => 1, // Masuk ke Departemen HRD (ID 1)
                'status' => 'Tetap',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nip' => '200005122024012002',
                'nama' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'telepon' => '089876543210',
                'jabatan' => 'Web Developer',
                'departemen_id' => 2, // Masuk ke Departemen IT (ID 2)
                'status' => 'Kontrak',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}