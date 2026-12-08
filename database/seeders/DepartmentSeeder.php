<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['Human Resources', 'HR', 'Hiring, payroll and employee relations', 'Islamabad'],
            ['Engineering', 'ENG', 'Software development and QA', 'Islamabad'],
            ['Finance', 'FIN', 'Accounting, budgeting and audit', 'Lahore'],
            ['Marketing', 'MKT', 'Brand, campaigns and social media', 'Karachi'],
            ['Sales', 'SAL', 'Client acquisition and account management', 'Lahore'],
            ['Operations', 'OPS', 'Daily operations and logistics', 'Rawalpindi'],
            ['IT Support', 'ITS', 'Internal systems and helpdesk', 'Islamabad'],
        ];

        foreach ($departments as [$name, $code, $description, $location]) {
            Department::updateOrCreate(
                ['code' => $code],
                compact('name', 'description', 'location')
            );
        }
    }
}
