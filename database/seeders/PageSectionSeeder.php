<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    /**
     * Seed default ordered homepage sections.
     */
    public function run(): void
    {
        $sections = [
            [
                'key' => 'hero',
                'title' => 'Hero Banner',
                'subtitle' => 'Main introduction, call-to-action buttons, CV downloads, and profile photo',
                'is_active' => true,
                'sort_order' => 1,
                'layout_variant' => 'default',
                'style_overrides' => [],
            ],
            [
                'key' => 'about',
                'title' => 'About Me',
                'subtitle' => 'A passionate full-stack developer with expertise in modern web technologies',
                'is_active' => true,
                'sort_order' => 2,
                'layout_variant' => 'grid-3',
                'style_overrides' => [],
            ],
            [
                'key' => 'projects',
                'title' => 'Featured Projects',
                'subtitle' => 'Some of my recent work and achievements',
                'is_active' => true,
                'sort_order' => 3,
                'layout_variant' => 'grid-2',
                'style_overrides' => [],
            ],
            [
                'key' => 'lab',
                'title' => 'In the Lab',
                'subtitle' => 'Projects currently in development',
                'is_active' => true,
                'sort_order' => 4,
                'layout_variant' => 'grid-2',
                'style_overrides' => [],
            ],
            [
                'key' => 'skills',
                'title' => 'Skills & Technologies',
                'subtitle' => 'Technologies I work with and my expertise levels',
                'is_active' => true,
                'sort_order' => 5,
                'layout_variant' => 'grid-4',
                'style_overrides' => [],
            ],
            [
                'key' => 'qa_achievements',
                'title' => 'Achievements',
                'subtitle' => 'My accomplishments, certifications, and milestones',
                'is_active' => true,
                'sort_order' => 6,
                'layout_variant' => 'grid-3',
                'style_overrides' => [],
            ],
            [
                'key' => 'contact',
                'title' => 'Get In Touch',
                'subtitle' => "Let's discuss your next project",
                'is_active' => true,
                'sort_order' => 7,
                'layout_variant' => 'grid-2',
                'style_overrides' => [],
            ],
        ];

        foreach ($sections as $section) {
            PageSection::firstOrCreate(
                ['key' => $section['key']],
                $section
            );
        }
    }
}
