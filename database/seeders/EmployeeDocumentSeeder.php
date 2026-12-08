<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Database\Seeder;

class EmployeeDocumentSeeder extends Seeder
{
    public function run(): void
    {
        Employee::all()->each(function (Employee $employee) {
            // Every employee gets a CNIC and a contract...
            foreach (['cnic', 'contract'] as $type) {
                EmployeeDocument::factory()->create([
                    'employee_id' => $employee->id,
                    'document_type' => $type,
                    'title' => ucfirst($type) . ' - ' . $employee->employee_code,
                ]);
            }

            // ...plus 0-2 random extra documents.
            EmployeeDocument::factory()
                ->count(fake()->numberBetween(0, 2))
                ->create(['employee_id' => $employee->id]);
        });
    }
}
