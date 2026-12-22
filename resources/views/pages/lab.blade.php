@extends('layout')

@section('title', 'In the Lab - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'Upcoming experiments, prototypes, and work-in-progress software projects from Sandipan Bhunia.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('lab') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glow';
        $hover = $modStyle['hover_effect'] ?? 'glow';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="In the Lab"
                subtitle="Active experiments, prototypes, and upcoming projects in my engineering roadmap"
                icon="🧪" />

            <div class="row g-4">
                @forelse($allLabProjects as $project)
                    @php
                        $ui = $project->ui_config ?? [];
                        $statusBadgeColor = $project->status === 'in_progress' ? '#f59e0b' : ($project->status === 'planning' ? '#06b6d4' : '#64748b');
                    @endphp
                    <div class="col-lg-6">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h4 class="fw-bold mb-1" style="color: var(--text-primary);">{{ $project->title }}</h4>
                                    @if($project->current_phase)
                                        <small style="color: var(--text-muted);">Current Phase: <strong style="color: var(--text-secondary);">{{ $project->current_phase }}</strong></small>
                                    @endif
                                </div>
                                <x-ui.badge :color="$ui['badge_color'] ?? $statusBadgeColor">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </x-ui.badge>
                            </div>

                            <p class="mb-4" style="color: var(--text-secondary);">{{ $project->description }}</p>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <small style="color: var(--text-muted);">Completion Progress</small>
                                    <small class="fw-bold" style="color: var(--text-primary);">{{ $project->progress_percentage }}%</small>
                                </div>
                                <div class="rounded-pill overflow-hidden" style="height: 10px; background: rgba(255,255,255,0.12);">
                                    <div class="h-100 rounded-pill" style="width: {{ $project->progress_percentage }}%; background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));"></div>
                                </div>
                            </div>

                            @if(!empty($project->milestones) && is_array($project->milestones))
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2" style="color: var(--text-primary);">Milestones</h6>
                                    <ul class="list-unstyled mb-0">
                                        @foreach($project->milestones as $milestone)
                                            <li class="small mb-1" style="color: var(--text-secondary);">
                                                <i class="fas fa-flag me-2" style="color: var(--accent-primary);"></i>{{ is_array($milestone) ? json_encode($milestone) : $milestone }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-auto pt-3" style="border-top: 1px solid var(--border-color);">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($project->tech_stack_array as $tech)
                                        <x-ui.badge variant="soft" :color="$ui['accent_color'] ?? '#94a3b8'">{{ trim($tech) }}</x-ui.badge>
                                    @endforeach
                                </div>
                                <small style="color: var(--text-muted);">
                                    <i class="fas fa-calendar-alt me-1"></i>{{ $project->expected_completion->format('M Y') }}
                                </small>
                            </div>
                        </x-ui.card>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p style="color: var(--text-muted);">No upcoming lab projects listed yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
