<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    private const FIRST_NAMES = [
        'Adi', 'Agus', 'Ayu', 'Bagus', 'Bambang', 'Bayu', 'Budi', 'Citra', 'Dewi', 'Dian',
        'Dimas', 'Dinda', 'Eka', 'Eko', 'Fajar', 'Fitri', 'Hendra', 'Indah', 'Intan', 'Joko',
        'Kartika', 'Laras', 'Maya', 'Nadia', 'Nabila', 'Putri', 'Rahma', 'Rangga', 'Ratna', 'Rina',
        'Rizky', 'Siti', 'Surya', 'Teguh', 'Wahyu', 'Wulan', 'Yoga', 'Yusuf',
    ];

    private const LAST_NAMES = [
        'Anggraini', 'Firmansyah', 'Gunawan', 'Handayani', 'Hidayat', 'Kurniawan', 'Kusuma', 'Lestari',
        'Maulana', 'Mulyani', 'Nugroho', 'Pangestu', 'Permata', 'Prasetyo', 'Pratama', 'Pratiwi',
        'Puspita', 'Putra', 'Putri', 'Rahmawati', 'Ramadhan', 'Santoso', 'Saputra', 'Setiawan',
        'Siregar', 'Susanti', 'Utami', 'Wibowo', 'Wijaya',
    ];

    protected $model = Employee::class;

    public function definition(): array
    {
        $indonesianFaker = fake('id_ID');

        return [
            'employee_number' => fake()->unique()->numerify('EMP-#####'),
            'name' => fake()->randomElement(self::FIRST_NAMES).' '.fake()->randomElement(self::LAST_NAMES),
            'email' => fake()->unique()->safeEmail(),
            'phone' => $indonesianFaker->phoneNumber(),
            'position' => fake()->randomElement([
                'Staf Administrasi',
                'Analis Data',
                'Akuntan',
                'Staf Keuangan',
                'Pengembang Perangkat Lunak',
                'Teknisi Jaringan',
                'Analis Sistem',
                'Staf Sumber Daya Manusia',
                'Manajer Operasional',
                'Petugas Layanan Pelanggan',
                'Staf Pemasaran',
                'Desainer Grafis',
                'Koordinator Proyek',
                'Pengawas Gudang',
                'Analis Bisnis',
            ]),
            'department' => fake()->randomElement(['Operasional', 'Keuangan', 'Teknologi', 'Sumber Daya Manusia']),
            'employment_status' => fake()->randomElement(['Aktif', 'Kontrak', 'Masa Percobaan', 'Nonaktif']),
            'joined_at' => fake()->dateTimeBetween('-5 years')->format('Y-m-d'),
        ];
    }
}
