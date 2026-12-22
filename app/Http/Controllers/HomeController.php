<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Project;
use App\Models\QaAchievement;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\UpcomingProject;
use App\Services\ThemeService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $data = $this->sharedPortfolioData();
            $data['sections'] = app(ThemeService::class)->getActiveSections();

            return view('home', $data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Database connection failed',
                'message' => $e->getMessage(),
                'suggestion' => 'Please check the deployment logs and database configuration',
            ], 500);
        }
    }

    public function about()
    {
        $data = $this->sharedPortfolioData();
        $data['educations'] = \App\Models\Education::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
        $data['services'] = [
            ['icon' => 'fas fa-laptop-code', 'title' => 'Web Development', 'desc' => 'Responsive, accessible full-stack web applications with clean UI/UX.'],
            ['icon' => 'fab fa-laravel', 'title' => 'Laravel Applications', 'desc' => 'MVC architecture, Blade components, auth systems, and admin dashboards.'],
            ['icon' => 'fas fa-bug', 'title' => 'Quality Assurance', 'desc' => 'Manual testing, structured test case design, regression checks, and bug reporting.'],
            ['icon' => 'fas fa-database', 'title' => 'Database Design', 'desc' => 'Normalized MySQL & PostgreSQL schemas, JSONB configs, and efficient queries.'],
            ['icon' => 'fas fa-plug', 'title' => 'API Development', 'desc' => 'RESTful JSON endpoints with validation, caching, and error handling.'],
            ['icon' => 'fas fa-tools', 'title' => 'Testing & Debugging', 'desc' => 'Root-cause analysis, performance profiling, and production deployment troubleshooting.'],
        ];

        return view('pages.about', $data);
    }

    public function projects()
    {
        $data = $this->sharedPortfolioData();
        $techSet = collect();
        foreach ($data['allProjects'] as $project) {
            foreach ($project->tech_stack_array as $tech) {
                $trimmed = trim($tech);
                if ($trimmed !== '') {
                    $techSet->push($trimmed);
                }
            }
        }
        $data['availableTechs'] = $techSet->unique()->sort()->values();

        return view('pages.projects', $data);
    }

    public function showProject(Project $project)
    {
        abort_unless($project->is_active, 404);

        $data = $this->sharedPortfolioData();
        $data['project'] = $project;
        $data['relatedProjects'] = Project::where('is_active', true)
            ->where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(2)
            ->get();

        return view('pages.project-show', $data);
    }

    public function lab()
    {
        $data = $this->sharedPortfolioData();
        $data['allLabProjects'] = UpcomingProject::where('is_active', true)
            ->orderBy('expected_completion')
            ->get();

        return view('pages.lab', $data);
    }

    public function skills()
    {
        $data = $this->sharedPortfolioData();

        return view('pages.skills', $data);
    }

    public function achievements()
    {
        $data = $this->sharedPortfolioData();
        $allAchievements = QaAchievement::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('achievement_date')
            ->get();
        $data['allAchievements'] = $allAchievements;
        $data['totalBugsFound'] = $allAchievements->sum('bugs_found');
        $data['uniqueTools'] = $allAchievements->pluck('tool_used')->filter()->unique()->count();

        return view('pages.achievements', $data);
    }

    public function contactPage()
    {
        $data = $this->sharedPortfolioData();

        return view('pages.contact', $data);
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Always persist the message to the database so it appears in /secret-gateway/messages
        \App\Models\ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        $settings = $this->getSettings();
        $adminEmail = $settings['email'] ?? 'sandipanbhunia18@gmail.com';

        // Best-effort email notification (does not fail the request if SMTP is not configured)
        try {
            \Illuminate\Support\Facades\Mail::raw(
                "New message from your portfolio website:\n\nName: {$validated['name']}\nEmail: {$validated['email']}\n\nMessage:\n{$validated['message']}",
                function ($message) use ($validated, $adminEmail) {
                    $message->to($adminEmail)
                        ->subject('Portfolio Contact: ' . $validated['subject'])
                        ->replyTo($validated['email'], $validated['name']);
                }
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact email notification skipped/failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message! It has been received successfully.',
        ]);
    }

    /**
     * Common portfolio datasets shared across all multipage views and the layout navbar.
     */
    private function sharedPortfolioData(): array
    {
        $projects = Project::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(4)
            ->get()
            ->unique('title');

        $allProjects = Project::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->unique('title');

        $upcomingProjects = UpcomingProject::where('is_active', true)
            ->orderBy('expected_completion')
            ->take(4)
            ->get();

        $skills = Skill::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $skillsByCategory = $skills->groupBy(fn ($s) => trim($s->category ?: 'General'))
            ->map(fn ($group) => $group->sortBy('sort_order'));

        $qaAchievements = QaAchievement::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $publicCvs = Cv::where('is_public', true)
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        return [
            'projects' => $projects,
            'allProjects' => $allProjects,
            'upcomingProjects' => $upcomingProjects,
            'skills' => $skills,
            'skillsByCategory' => $skillsByCategory,
            'qaAchievements' => $qaAchievements,
            'settings' => $this->getSettings(),
            'publicCvs' => $publicCvs,
        ];
    }

    private function getSettings(): array
    {
        try {
            $dbSettings = Setting::all()->pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            $dbSettings = [];
        }

        $defaults = [
            'site_title' => 'Sandipan Bhunia - Full Stack Developer',
            'site_description' => 'Passionate full-stack developer skilled in PHP, Laravel, MySQL, and modern web technologies.',
            'hero_title' => "Hi, I'm Sandipan",
            'hero_subtitle' => 'Full Stack Developer & QA Engineer',
            'hero_description' => 'Passionate about building dynamic web applications, real-time billing systems, and secure dashboards.',
            'email' => 'sandipanbhunia18@gmail.com',
            'phone' => '+91 8972966158',
            'location' => 'Chaltatalya, Khejuri, Purba Medinipur, 721431',
            'github' => 'https://github.com/Sandip-2005',
            'linkedin' => 'https://linkedin.com/in/sandipan-bhunia/',
            'profile_photo' => 'assets/images/sandipan-profile.jpg',
        ];

        return array_merge($defaults, $dbSettings);
    }
}
