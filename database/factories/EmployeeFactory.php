<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Employee> */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $first = fake()->firstName();
        $last = fake()->lastName();
        $hired = fake()->dateTimeBetween('-8 years', '-1 month');

        return [
            'employee_code' => 'EMP-' . fake()->unique()->numerify('#####'),
            'first_name' => $first,
            'last_name' => $last,
            'email' => strtolower($first . '.' . $last) . fake()->unique()->numerify('##') . '@company.test',
            'phone' => fake()->numerify('03#########'),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-21 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country' => 'Pakistan',
            'hire_date' => $hired->format('Y-m-d'),
            'termination_date' => null,
            'salary' => fake()->numberBetween(40, 400) * 1000,
            'status' => 'active',
            'department_id' => Department::factory(),
            'designation_id' => Designation::factory(),
            'manager_id' => null,
        ];
    }

    public function onLeave(): static
    {
        return $this->state(fn () => ['status' => 'on_leave']);
    }

    public function terminated(): static
    {
        return $this->state(function (array $attrs) {
            return [
                'status' => 'terminated',
                'termination_date' => fake()->dateTimeBetween($attrs['hire_date'], 'now')->format('Y-m-d'),
            ];
        });
    }
}
