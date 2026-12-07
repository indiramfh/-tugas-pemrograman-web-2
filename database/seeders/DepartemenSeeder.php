<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departemens')->insert([
            [
                'kode' => 'HRD', 
                'nama_departemen' => 'Human Resources Department', 
                'lokasi' => 'Lantai 1', 
                'kepala' => 'Budi Santoso', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'kode' => 'IT', 
                'nama_departemen' => 'Information Technology', 
                'lokasi' => 'Lantai 2', 
                'kepala' => 'Siti Aminah', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'kode' => 'FIN', 
                'nama_departemen' => 'Finance & Accounting', 
                'lokasi' => 'Lantai 3', 
                'kepala' => 'Ahmad Fauzi', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);
    }
}