@extends('layout')

@section('content')
    @php
        $projStyle = $themeService?->getModuleStyle('projects') ?? ['card_variant' => 'elevated', 'hover_effect' => 'lift', 'border_style' => 'solid'];
        $labStyle  = $themeService?->getModuleStyle('lab') ?? ['card_variant' => 'elevated', 'hover_effect' => 'lift', 'border_style' => 'solid'];
        $qaStyle   = $themeService?->getModuleStyle('qa_achievements') ?? ['card_variant' => 'elevated', 'hover_effect' => 'lift', 'border_style' => 'solid'];
        $ctaStyle  = $themeService?->getModuleStyle('contact') ?? ['card_variant' => 'elevated', 'hover_effect' => 'none', 'border_style' => 'solid'];

        $cardClasses = fn (array $s, array $ui = []) => implode(' ', [
            'obsidian-card',
            'ui-card--' . ($ui['variant'] ?? $s['card_variant'] ?? 'elevated'),
            'ui-hover--' . ($ui['hover_effect'] ?? $s['hover_effect'] ?? 'lift'),
            'ui-border--' . ($ui['border_style'] ?? $s['border_style'] ?? 'solid'),
        ]);
    @endphp

    {{-- HERO --}}
    <section id="home" class="hero-grid-section text-center">
        <div class="hero-grid-bg"></div>
        <div class="hero-glow-orb"></div>

        <svg class="hero-sparkle d-none d-sm-block" style="top: 18%; left: 16%; width: 22px; height: 22px; animation-delay: 0s;" viewBox="0 0 24 24" fill="none">
            <path d="M12 0C12.6 7.4 16.6 11.4 24 12C16.6 12.6 12.6 16.6 12 24C11.4 16.6 7.4 12.6 0 12C7.4 11.4 11.4 7.4 12 0Z" fill="#D8A7FF"/>
        </svg>
        <svg class="hero-sparkle" style="top: 22%; right: 14%; width: 28px; height: 28px; animation-delay: 1.2s;" viewBox="0 0 24 24" fill="none">
            <path d="M12 0C12.6 7.4 16.6 11.4 24 12C16.6 12.6 12.6 16.6 12 24C11.4 16.6 7.4 12.6 0 12C7.4 11.4 11.4 7.4 12 0Z" fill="#FFD6BA"/>
        </svg>
        <svg class="hero-sparkle d-none d-md-block" style="bottom: 24%; left: 20%; width: 26px; height: 26px; animation-delay: 2.1s;" viewBox="0 0 24 24" fill="none">
            <path d="M12 0C12.6 7.4 16.6 11.4 24 12C16.6 12.6 12.6 16.6 12 24C11.4 16.6 7.4 12.6 0 12C7.4 11.4 11.4 7.4 12 0Z" fill="#8B8BFF"/>
        </svg>
        <svg class="hero-sparkle d-none d-sm-block" style="bottom: 20%; right: 19%; width: 18px; height: 18px; animation-delay: 0.7s;" viewBox="0 0 24 24" fill="none">
            <path d="M12 0C12.6 7.4 16.6 11.4 24 12C16.6 12.6 12.6 16.6 12 24C11.4 16.6 7.4 12.6 0 12C7.4 11.4 11.4 7.4 12 0Z" fill="#D8A7FF" fill-opacity="0.85"/>
        </svg>

        <div class="container-obsidian position-relative" style="z-index: 2;">
            <h1 class="hero-title">
                I design and build clean,
                <span class="text-gradient">scalable web applications</span>
            </h1>

            <p class="hero-subtitle">
                {{ $settings['hero_subtitle'] ?? 'Full-Stack Laravel Developer & QA Automation Engineer' }}
                @if(!empty($settings['hero_description']))
                    — {{ $settings['hero_description'] }}
                @endif
            </p>

            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                <a href="{{ route('projects.index') }}" class="btn-pill-outline btn-pill-lg">View Projects</a>
                <a href="{{ route('contact.page') }}" class="btn-pill-gradient btn-pill-lg">
                    <span>Hire Me</span>
                    <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.78rem;"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- TECH STACK MARQUEE --}}
    @if(isset($skills) && $skills->count() > 0)
        <section class="marquee-strip" aria-label="Technology Stack">
            <div class="marquee-track">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    @foreach($skills as $skill)
                        @php
                            $iconVal = trim((string) $skill->icon);
                            $isFa = $iconVal !== '' && preg_match('/\b(fa|fas|far|fab|fal|fad)\b|\bfa-[a-z0-9-]+/i', $iconVal) === 1;
                        @endphp
                        <span class="marquee-item">
                            @if($isFa)
                                <i class="{{ $iconVal }}"></i>
                            @elseif($iconVal !== '')
                                <span>{{ $iconVal }}</span>
                            @else
                                <i class="fas fa-code"></i>
                            @endif
                            <span>{{ $skill->name }}</span>
                        </span>
                        <span class="marquee-sep" aria-hidden="true">✦</span>
                    @endforeach
                @endfor
            </div>
        </section>
    @endif

    {{-- PROCESS TIMELINE + FEATURED PROJECTS --}}
    <section class="py-5" style="padding-top: 4.5rem !important; padding-bottom: 3rem !important;">
        <div class="container-obsidian">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5" id="process">
                    <h2 class="section-heading mb-4">
                        My process to build &amp; test
                        <span class="sparkle-inline">✦</span>
                    </h2>

                    <div class="process-timeline mt-3">
                        <div class="process-step">
                            <span class="process-num">1</span>
                            <svg class="process-icon" viewBox="0 0 32 32" fill="none"><defs><linearGradient id="pg1" x1="0" y1="0" x2="32" y2="32"><stop offset="0%" stop-color="#8B8BFF"/><stop offset="100%" stop-color="#FFD6BA"/></linearGradient></defs><path d="M16 4A12 12 0 1 0 28 16L16 16Z" fill="url(#pg1)"/></svg>
                            <div>
                                <h5 class="fw-semibold mb-1" style="font-size: 1rem;">Architecture &amp; Design Research</h5>
                                <p class="small mb-0" style="color: var(--text-secondary);">Systematic exploration of requirements, PostgreSQL schema design, modular API planning, and clean UI/UX structure before writing code.</p>
                            </div>
                        </div>

                        <div class="process-step">
                            <span class="process-num">2</span>
                            <svg class="process-icon" viewBox="0 0 32 32" fill="none"><defs><linearGradient id="pg2" x1="0" y1="0" x2="32" y2="32"><stop offset="0%" stop-color="#D8A7FF"/><stop offset="100%" stop-color="#8B8BFF"/></linearGradient></defs><circle cx="16" cy="16" r="12" fill="url(#pg2)" fill-opacity="0.25"/><path d="M16 4A12 12 0 0 1 28 16H16V4Z" fill="url(#pg2)"/></svg>
                            <div>
                                <h5 class="fw-semibold mb-1" style="font-size: 1rem;">Full-Stack Development (Laravel &amp; Docker)</h5>
                                <p class="small mb-0" style="color: var(--text-secondary);">Building clean MVC backends, reusable Blade components, secure authentication, and containerized Docker environments for parity across dev and production.</p>
                            </div>
                        </div>

                        <div class="process-step">
                            <span class="process-num">3</span>
                            <svg class="process-icon" viewBox="0 0 32 32" fill="none"><defs><linearGradient id="pg3" x1="0" y1="0" x2="32" y2="32"><stop offset="0%" stop-color="#FFD6BA"/><stop offset="100%" stop-color="#D8A7FF"/></linearGradient></defs><path d="M16 4A12 12 0 1 1 6.5 23.3L16 16V4Z" fill="url(#pg3)"/></svg>
                            <div>
                                <h5 class="fw-semibold mb-1" style="font-size: 1rem;">QA, Automation &amp; Deployment (CI/CD to Render)</h5>
                                <p class="small mb-0" style="color: var(--text-secondary);">Thorough manual testing, structured test cases, bug hunting, and reliable automated deployments to Render with PostgreSQL migrations and caching.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" id="projects">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="section-heading mb-0">
                            Featured Projects
                            <span class="sparkle-inline">✦</span>
                        </h2>
                        <a href="{{ route('projects.index') }}" class="small text-decoration-none fw-medium" style="color: var(--text-secondary);">
                            View all <i class="fas fa-arrow-right ms-1" style="font-size: 0.72rem;"></i>
                        </a>
                    </div>

                    @if(isset($projects) && $projects->count() > 0)
                        <div class="row g-3">
                            @foreach($projects as $index => $project)
                                @php $pUi = $project->ui_config ?? []; @endphp
                                <div class="col-md-6">
                                    <article class="{{ $cardClasses($projStyle, $pUi) }}">
                                        <div class="project-banner">
                                            @if($project->image)
                                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}">
                                            @else
                                                <div class="project-banner-placeholder {{ $index % 2 === 1 ? 'alt' : '' }}">
                                                    {{ strtoupper(substr($project->title, 0, 2)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <h5 class="fw-bold mb-2" style="font-size: 1.05rem;">{{ $project->title }}</h5>
                                        <p class="small mb-3" style="color: var(--text-secondary); line-height: 1.55;">{{ Str::limit($project->description, 105) }}</p>
                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            @foreach(array_slice($project->tech_stack_array, 0, 4) as $tech)
                                                <span class="tech-pill">{{ trim($tech) }}</span>
                                            @endforeach
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mt-auto pt-2" style="border-top: 1px solid var(--border-hairline);">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($project->live_link)
                                                    <a href="{{ $project->live_link }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--text-secondary);"><i class="fas fa-arrow-up-right-from-square" style="font-size: 0.7rem;"></i> Demo</a>
                                                @endif
                                                @if($project->github_link)
                                                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--text-secondary);"><i class="fab fa-github"></i> GitHub</a>
                                                @endif
                                            </div>
                                            <a href="{{ route('projects.show', $project) }}" class="small text-decoration-none fw-medium" style="color: var(--accent-mid);">Details →</a>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="{{ $cardClasses($projStyle) }} text-center py-5"><p class="mb-0" style="color: var(--text-muted);">No featured projects published yet.</p></div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- IN THE LAB (WIP) + QA ACHIEVEMENTS --}}
    <section class="py-5">
        <div class="container-obsidian">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5" id="lab">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="section-heading mb-0">
                            In the Lab (WIP)
                            <span class="sparkle-inline">✦</span>
                        </h2>
                        <a href="{{ route('lab') }}" class="small text-decoration-none fw-medium" style="color: var(--text-secondary);">Roadmap →</a>
                    </div>

                    @if(isset($upcomingProjects) && $upcomingProjects->count() > 0)
                        <div class="d-flex flex-column gap-3">
                            @foreach($upcomingProjects as $item)
                                @php $lUi = $item->ui_config ?? []; @endphp
                                <div class="{{ $cardClasses($labStyle, $lUi) }}">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <h6 class="fw-semibold mb-0" style="color: var(--text-primary);">{{ $item->title }}</h6>
                                        <span class="small flex-shrink-0" style="color: var(--text-muted);">{{ $item->expected_completion ? $item->expected_completion->format('M Y') : ucfirst(str_replace('_', ' ', $item->status)) }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="lab-progress-track flex-grow-1"><div class="lab-progress-fill" style="width: {{ max(0, min(100, (int) $item->progress_percentage)) }}%;"></div></div>
                                        <span class="small fw-semibold" style="color: var(--text-primary); min-width: 36px; text-align: right;">{{ (int) $item->progress_percentage }}%</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span class="small" style="color: var(--text-secondary);">{{ Str::limit($item->description, 65) }}</span>
                                        <span class="tech-pill">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="{{ $cardClasses($labStyle) }} text-center py-4"><p class="small mb-0" style="color: var(--text-muted);">No lab experiments active right now.</p></div>
                    @endif
                </div>

                <div class="col-lg-7" id="achievements">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="section-heading mb-0">
                            QA Achievements
                            <span class="sparkle-inline">✦</span>
                        </h2>
                        <a href="{{ route('achievements') }}" class="small text-decoration-none fw-medium" style="color: var(--text-secondary);">All milestones →</a>
                    </div>

                    @if(isset($qaAchievements) && $qaAchievements->count() > 0)
                        <div class="row g-3">
                            @foreach($qaAchievements->take(6) as $ach)
                                @php $qUi = $ach->ui_config ?? []; @endphp
                                <div class="col-sm-6 col-md-4">
                                    <div class="{{ $cardClasses($qaStyle, $qUi) }}">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="fs-5">{{ $ach->tool_icon }}</span>
                                            <span class="tech-pill">{{ $ach->tool_used }}</span>
                                        </div>
                                        @if($ach->bugs_found > 0)
                                            <div class="metric-gradient mb-1">{{ $ach->bugs_found }}+</div>
                                        @else
                                            <div class="metric-gradient mb-1" style="font-size: 1.35rem;">{{ $ach->achievement_date ? $ach->achievement_date->format('Y') : 'QA' }}</div>
                                        @endif
                                        <h6 class="fw-semibold mb-1" style="font-size: 0.92rem;">{{ $ach->title }}</h6>
                                        <p class="small mb-0 mt-auto" style="color: var(--text-secondary); font-size: 0.78rem;">{{ Str::limit($ach->impact ?: $ach->description, 68) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="{{ $cardClasses($qaStyle) }} text-center py-4"><p class="small mb-0" style="color: var(--text-muted);">No QA achievements published yet.</p></div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5" id="contact">
        <div class="container-obsidian">
            <div class="cta-obsidian ui-card--{{ $ctaStyle['card_variant'] ?? 'elevated' }} ui-border--{{ $ctaStyle['border_style'] ?? 'solid' }}">
                <h2 class="fw-bold mb-3 position-relative" style="font-size: clamp(1.65rem, 3.2vw, 2.35rem); letter-spacing: -0.03em;">
                    Have an idea about a project?
                </h2>
                <p class="mb-4 mx-auto position-relative" style="max-width: 520px; color: var(--text-secondary);">
                    Let's build something scalable, reliable, and thoughtfully tested together.
                </p>
                <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 position-relative">
                    <a href="{{ route('contact.page') }}" class="btn-pill-gradient btn-pill-lg">
                        <span>Get in Touch</span>
                        <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.78rem;"></i>
                    </a>
                    @if(isset($publicCvs) && $publicCvs->count() > 0)
                        @php $primaryCv = $publicCvs->first(); @endphp
                        <a href="{{ $primaryCv->download_url }}" target="_blank" rel="noopener noreferrer" class="btn-pill-outline btn-pill-lg">
                            <i class="fas fa-file-arrow-down"></i><span>Download CV</span>
                        </a>
                        <button type="button"
                            onclick="viewCV('{{ $primaryCv->id }}', '{{ addslashes($primaryCv->label) }}', '{{ $primaryCv->embed_url }}', '{{ $primaryCv->download_url }}')"
                            class="btn-pill-outline btn-pill-lg">
                            <i class="fas fa-eye"></i><span>Preview CV</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
