<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        Education::firstOrCreate(
            ['degree' => 'Bachelor of Computer Application (BCA)'],
            [
                'institution' => 'Contai College (MAKAUT)',
                'location' => 'Purba Medinipur',
                'period' => '2023 – 2026',
                'status_badge' => '4 Semesters Completed',
                'summary' => 'Consistent academic excellence across programming fundamentals, database systems, software engineering, and web technologies.',
                'score_label' => 'Avg SGPA',
                'score_value' => null, // auto-calculated from semesters
                'semesters' => [
                    ['label' => 'Semester 1', 'sgpa' => 8.86],
                    ['label' => 'Semester 2', 'sgpa' => 8.18],
                    ['label' => 'Semester 3', 'sgpa' => 7.43],
                    ['label' => 'Semester 4', 'sgpa' => 7.83],
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
    }
}
