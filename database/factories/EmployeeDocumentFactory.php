<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EmployeeDocument> */
class EmployeeDocumentFactory extends Factory
{
    protected $model = EmployeeDocument::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['cnic', 'passport', 'resume', 'contract', 'degree', 'certificate', 'other']);
        $needsExpiry = in_array($type, ['cnic', 'passport']);
        $issued = fake()->dateTimeBetween('-6 years', '-1 month');

        return [
            'employee_id' => Employee::factory(),
            'document_type' => $type,
            'title' => ucfirst($type) . ' - ' . fake()->words(2, true),
            'file_path' => 'employee-documents/' . fake()->uuid() . '.pdf',
            'original_name' => $type . '_' . fake()->numerify('####') . '.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(50_000, 5_000_000),
            'issued_date' => $issued->format('Y-m-d'),
            'expiry_date' => $needsExpiry
                ? (clone $issued)->modify('+' . fake()->numberBetween(3, 10) . ' years')->format('Y-m-d')
                : null,
        ];
    }
}
