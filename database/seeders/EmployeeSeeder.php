<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::query()->oldest()->limit(100)->get();

        foreach ($employees as $employee) {
            $indonesianData = Employee::factory()->make()->only([
                'name',
                'phone',
                'position',
                'department',
                'employment_status',
            ]);

            $employee->update($indonesianData);
        }

        $remainingEmployees = 100 - $employees->count();

        if ($remainingEmployees > 0) {
            Employee::factory()->count($remainingEmployees)->create();
        }
    }
}
