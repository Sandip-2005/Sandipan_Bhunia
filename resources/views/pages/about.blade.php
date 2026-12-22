@extends('layout')

@section('title', 'About Me - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'Learn about Sandipan Bhunia — BCA student at Contai College (MAKAUT), Full-Stack Laravel Developer, and QA Engineer from West Bengal, India.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('about') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glass';
        $hover = $modStyle['hover_effect'] ?? 'lift';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="About Me"
                :subtitle="$settings['hero_subtitle'] ?? 'Full Stack Developer & QA Engineer'" />

            <!-- Intro Profile Card -->
            <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <img src="{{ asset($settings['profile_photo'] ?? 'images/default-avatar.svg') }}"
                             onerror="this.src='{{ asset('images/default-avatar.svg') }}'"
                             alt="Sandipan Bhunia"
                             class="rounded-circle shadow-lg"
                             style="width: 210px; height: 210px; object-fit: cover; border: 3px solid var(--accent-primary);">
                    </div>
                    <div class="col-md-8">
                        <x-ui.badge class="mb-3">BCA Student (2023–2026) • MAKAUT</x-ui.badge>
                        <h3 class="fw-bold mb-3" style="color: var(--text-primary);">Sandipan Bhunia</h3>
                        <p class="lead mb-3" style="color: var(--text-secondary);">
                            {{ $settings['hero_description'] ?? 'Passionate about building dynamic web applications, real-time billing systems, and secure dashboards.' }}
                        </p>
                        <p class="mb-4" style="color: var(--text-muted);">
                            Based in {{ $settings['location'] ?? 'Chaltatalya, Khejuri, Purba Medinipur, 721431' }}, West Bengal, India.
                            I focus on end-to-end Laravel web development, relational database architecture (MySQL & PostgreSQL),
                            and rigorous quality assurance through manual testing, structured test case design, and bug reporting.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <x-ui.button href="{{ route('projects.index') }}">
                                <i class="fas fa-folder-open me-2"></i>Explore Projects
                            </x-ui.button>
                            <x-ui.button href="{{ route('contact.page') }}" variant="outline">
                                <i class="fas fa-envelope me-2"></i>Contact Me
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </x-ui.card>

            <!-- Dynamic Education & Academic Performance -->
            @foreach($educations as $edu)
                @php $eduSemesters = $edu->semesters ?? []; @endphp
                <div class="row g-4 mb-4">
                    <div class="{{ count($eduSemesters) > 0 ? 'col-lg-6' : 'col-12' }}">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-graduation-cap fa-2x me-3" style="color: var(--accent-primary);"></i>
                                <div>
                                    <h4 class="fw-bold mb-0" style="color: var(--text-primary);">Education</h4>
                                    @if($edu->period)
                                        <small style="color: var(--text-muted);">{{ $edu->period }}</small>
                                    @endif
                                </div>
                            </div>
                            <h5 class="fw-semibold mb-1" style="color: var(--text-primary);">{{ $edu->degree }}</h5>
                            <p class="mb-3" style="color: var(--text-secondary);">
                                {{ $edu->institution }}@if($edu->location), {{ $edu->location }}@endif
                            </p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @if($edu->display_score)
                                    <x-ui.badge>{{ $edu->score_label ?: 'Avg SGPA' }}: {{ $edu->display_score }}</x-ui.badge>
                                @endif
                                @if($edu->status_badge)
                                    <x-ui.badge variant="soft" color="#10b981">{{ $edu->status_badge }}</x-ui.badge>
                                @endif
                            </div>
                            @if($edu->summary)
                                <p class="small mb-0" style="color: var(--text-muted);">{{ $edu->summary }}</p>
                            @endif
                        </x-ui.card>
                    </div>

                    @if(count($eduSemesters) > 0)
                        <div class="col-lg-6">
                            <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle">
                                <h4 class="fw-bold mb-4" style="color: var(--text-primary);">
                                    <i class="fas fa-chart-bar me-2" style="color: var(--accent-secondary);"></i>Semester SGPA Breakdown
                                </h4>
                                <div class="space-y-3">
                                    @foreach($eduSemesters as $sem)
                                        @php $sgpa = (float) ($sem['sgpa'] ?? 0); @endphp
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="small fw-semibold" style="color: var(--text-secondary);">{{ $sem['label'] ?? 'Semester' }}</span>
                                                <span class="small fw-bold" style="color: var(--text-primary);">{{ number_format($sgpa, 2) }}</span>
                                            </div>
                                            <div class="rounded-pill overflow-hidden" style="height: 10px; background: rgba(139,139,255,0.14);">
                                                <div class="h-100 rounded-pill" style="width: {{ max(0, min(100, ($sgpa / 10) * 100)) }}%; background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </x-ui.card>
                        </div>
                    @endif
                </div>
            @endforeach
            <div class="mb-4"></div>

            <!-- Services & Core Capabilities -->
            <x-ui.section-header
                title="Services & Capabilities"
                subtitle="How I help turn ideas into reliable, production-ready software" />

            <div class="row g-4 mb-5">
                @foreach($services as $svc)
                    <div class="col-md-6 col-lg-4">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle">
                            <div class="mb-3">
                                <i class="{{ $svc['icon'] }} fa-2x" style="color: var(--accent-primary);"></i>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: var(--text-primary);">{{ $svc['title'] }}</h5>
                            <p class="mb-0" style="color: var(--text-secondary);">{{ $svc['desc'] }}</p>
                        </x-ui.card>
                    </div>
                @endforeach
            </div>

            <!-- Resume Downloads -->
            @if(isset($publicCvs) && $publicCvs->count() > 0)
                <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="text-center">
                    <h4 class="fw-bold mb-3" style="color: var(--text-primary);">
                        <i class="fas fa-file-pdf text-danger me-2"></i>Curriculum Vitae / Resumes
                    </h4>
                    <p class="mb-4" style="color: var(--text-secondary);">Preview or download the latest copy of my resume.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        @foreach($publicCvs as $cv)
                            <a href="{{ $cv->download_url }}" class="btn-cv-download" target="_blank">
                                <i class="fas fa-download me-2"></i>Download {{ $cv->label }}
                            </a>
                            <button onclick="viewCV('{{ $cv->id }}', '{{ addslashes($cv->label) }}', '{{ $cv->embed_url }}', '{{ $cv->download_url }}')" class="btn-cv-view">
                                <i class="fas fa-eye me-2"></i>Preview {{ $cv->label }}
                            </button>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif
        </div>
    </section>
@endsection
