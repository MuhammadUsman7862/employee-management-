<?php

namespace Database\Factories;

use App\Models\Designation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Designation> */
class DesignationFactory extends Factory
{
    protected $model = Designation::class;

    public function definition(): array
    {
        $min = fake()->numberBetween(40, 150) * 1000;

        return [
            'title' => fake()->unique()->jobTitle(),
            'level' => fake()->numberBetween(1, 10),
            'min_salary' => $min,
            'max_salary' => $min + fake()->numberBetween(20, 80) * 1000,
            'description' => fake()->sentence(),
        ];
    }
}
