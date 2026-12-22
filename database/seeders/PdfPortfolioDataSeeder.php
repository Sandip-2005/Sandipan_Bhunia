<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\UpcomingProject;
use Illuminate\Database\Seeder;

class PdfPortfolioDataSeeder extends Seeder
{
    /**
     * Fill portfolio records from the uploaded PDF snapshot (sandipanbhunia.onrender.com)
     * without duplicating existing entries.
     */
    public function run(): void
    {
        // Settings from PDF
        $settings = [
            ['key' => 'site_title', 'value' => 'Sandipan Bhunia - Full Stack Developer', 'group' => 'general'],
            ['key' => 'hero_title', 'value' => "Hi, I'm Sandipan", 'group' => 'hero'],
            ['key' => 'hero_subtitle', 'value' => 'Full Stack Developer & QA Engineer', 'group' => 'hero'],
            ['key' => 'hero_description', 'value' => 'Passionate about building dynamic web applications, real-time billing systems, and secure dashboards.', 'group' => 'hero'],
            ['key' => 'email', 'value' => 'sandipanbhunia18@gmail.com', 'group' => 'contact'],
            ['key' => 'phone', 'value' => '+91 8972966158', 'group' => 'contact'],
            ['key' => 'location', 'value' => 'Chaltatalya, Khejuri, Purba Medinipur, 721431', 'group' => 'contact'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }

        // Projects from PDF
        Project::firstOrCreate(
            ['title' => 'E-Billing System'],
            [
                'description' => 'Currently developing a full-stack Inventory & POS System using Laravel and MySQL. Features multi-shop management, real-time billing, and reporting.',
                'tech_stack' => 'PHP, Laravel, HTML, CSS, Bootstrap-5.3, JavaScript, MySQL',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Project::firstOrCreate(
            ['title' => 'Online Voting System'],
            [
                'description' => 'Built a full-stack web application for managing digital elections with separate Admin and Voter dashboards.',
                'tech_stack' => 'PHP, HTML, CSS, Bootstrap-5.3, JavaScript, MySQL',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        // In the Lab (Upcoming Project) from PDF
        UpcomingProject::firstOrCreate(
            ['title' => 'My Own Portfolio'],
            [
                'description' => 'Creating my own portfolios.',
                'tech_stack' => 'Laravel, Bootstrap, js, Tailwind CSS',
                'progress_percentage' => 30,
                'expected_completion' => '2027-04-01',
                'status' => 'planning',
                'current_phase' => 'Design',
                'is_active' => true,
            ]
        );

        // Skills from PDF (adds missing Tailwind CSS + QA skills)
        $skills = [
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'proficiency_level' => 5, 'icon' => 'fas fa-wind', 'description' => 'Utility-first CSS framework for modern web interfaces', 'experience_text' => '1+ Year Experience', 'projects_text' => 'Multiple Projects', 'sort_order' => 11],
            ['name' => 'Manual Testing', 'category' => 'QA', 'proficiency_level' => 5, 'icon' => 'fas fa-vial', 'description' => 'Professional expertise in Manual Testing', 'experience_text' => '3+ Years Experience', 'projects_text' => '10+ Projects', 'sort_order' => 12],
            ['name' => 'Test Case Design', 'category' => 'QA', 'proficiency_level' => 5, 'icon' => 'fas fa-clipboard-check', 'description' => 'Professional expertise in Test Case Design', 'experience_text' => '3+ Years Experience', 'projects_text' => '10+ Projects', 'sort_order' => 13],
            ['name' => 'Bug Reporting', 'category' => 'QA', 'proficiency_level' => 5, 'icon' => 'fas fa-bug', 'description' => 'Professional expertise in Bug Reporting', 'experience_text' => '3+ Years Experience', 'projects_text' => '10+ Projects', 'sort_order' => 14],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['name' => $skill['name']],
                array_merge($skill, ['is_active' => true, 'is_featured' => true])
            );
        }
    }
}
