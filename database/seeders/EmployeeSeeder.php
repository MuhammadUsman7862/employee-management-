<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();
        $senior = Designation::where('level', '>=', 5)->get();
        $junior = Designation::where('level', '<', 5)->get();

        // One manager per department (senior designation).
        $managers = $departments->map(fn ($dept) => Employee::factory()->create([
            'department_id' => $dept->id,
            'designation_id' => $senior->random()->id,
            'hire_date' => fake()->dateTimeBetween('-10 years', '-5 years')->format('Y-m-d'),
        ]));

        // 55 regular employees reporting to their department manager.
        for ($i = 0; $i < 55; $i++) {
            $manager = $managers->random();
            $designation = $junior->random();

            $factory = Employee::factory();
            if ($i % 15 === 0) {
                $factory = $factory->onLeave();
            } elseif ($i % 20 === 0) {
                $factory = $factory->terminated();
            }

            $factory->create([
                'department_id' => $manager->department_id,
                'designation_id' => $designation->id,
                'manager_id' => $manager->id,
                'salary' => fake()->numberBetween(
                    (int) $designation->min_salary / 1000,
                    (int) $designation->max_salary / 1000
                ) * 1000,
            ]);
        }
    }
}
