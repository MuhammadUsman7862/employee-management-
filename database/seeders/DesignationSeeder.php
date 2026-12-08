<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            ['Chief Executive Officer', 10, 900000, 1500000],
            ['Director', 9, 600000, 900000],
            ['General Manager', 8, 450000, 650000],
            ['Senior Manager', 7, 300000, 450000],
            ['Manager', 6, 220000, 320000],
            ['Team Lead', 5, 160000, 240000],
            ['Senior Software Engineer', 5, 150000, 260000],
            ['Software Engineer', 4, 90000, 160000],
            ['Associate Engineer', 3, 60000, 100000],
            ['HR Officer', 3, 60000, 110000],
            ['Accountant', 3, 60000, 120000],
            ['Marketing Executive', 3, 55000, 100000],
            ['Sales Executive', 3, 55000, 100000],
            ['Intern', 1, 25000, 45000],
        ];

        foreach ($designations as [$title, $level, $min, $max]) {
            Designation::updateOrCreate(
                ['title' => $title],
                [
                    'level' => $level,
                    'min_salary' => $min,
                    'max_salary' => $max,
                    'description' => "$title role",
                ]
            );
        }
    }
}
