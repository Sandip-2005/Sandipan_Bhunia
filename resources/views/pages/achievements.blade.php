@extends('layout')

@section('title', 'Achievements - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'QA achievements, manual testing milestones, bug hunting impact, and academic highlights of Sandipan Bhunia.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('qa_achievements') ?? [];
        $variant = $modStyle['card_variant'] ?? 'elevated';
        $hover = $modStyle['hover_effect'] ?? 'lift';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="Achievements & QA Milestones"
                subtitle="Academic honors, full-stack deliveries, and quality assurance impact"
                icon="🏆" />

            <!-- Summary Metrics -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="text-center">
                        <div class="display-6 fw-bold mb-1" style="color: var(--accent-primary);">{{ $allAchievements->count() }}</div>
                        <div class="small" style="color: var(--text-secondary);">Total Achievements</div>
                    </x-ui.card>
                </div>
                <div class="col-md-4">
                    <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="text-center">
                        <div class="display-6 fw-bold mb-1" style="color: var(--accent-secondary);">{{ $totalBugsFound }}</div>
                        <div class="small" style="color: var(--text-secondary);">Bugs Identified</div>
                    </x-ui.card>
                </div>
                <div class="col-md-4">
                    <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="text-center">
                        <div class="display-6 fw-bold mb-1" style="color: #34d399;">{{ $uniqueTools }}</div>
                        <div class="small" style="color: var(--text-secondary);">Tools & Workflows</div>
                    </x-ui.card>
                </div>
            </div>

            <!-- Achievements Grid -->
            <div class="row g-4">
                @forelse($allAchievements as $achievement)
                    @php
                        $ui = $achievement->ui_config ?? [];
                        $badgeColor = $achievement->achievement_type === 'bug_found' ? '#ef4444' : ($achievement->achievement_type === 'automation_created' ? '#06b6d4' : '#10b981');
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3 fs-3">{{ $achievement->tool_icon }}</div>
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--text-primary);">{{ $achievement->title }}</h5>
                                    <x-ui.badge :color="$ui['badge_color'] ?? $badgeColor">
                                        {{ ucfirst(str_replace('_', ' ', $achievement->achievement_type)) }}
                                    </x-ui.badge>
                                </div>
                            </div>

                            <p class="mb-4" style="color: var(--text-secondary);">{{ $achievement->description }}</p>

                            <div class="d-flex justify-content-between small mb-3" style="color: var(--text-muted);">
                                <span>Tool: <strong style="color: var(--text-primary);">{{ $achievement->tool_used }}</strong></span>
                                <span>{{ $achievement->achievement_date->format('M Y') }}</span>
                            </div>

                            @if($achievement->bugs_found > 0)
                                <div class="small mb-3" style="color: #fca5a5;">
                                    <i class="fas fa-bug me-1"></i><strong>{{ $achievement->bugs_found }}</strong> bugs caught
                                </div>
                            @endif

                            @if($achievement->impact)
                                <div class="mt-auto impact-callout">
                                    <i class="fas fa-chart-line me-2"></i>{{ $achievement->impact }}
                                </div>
                            @endif

                            @if($achievement->evidence_link)
                                <a href="{{ $achievement->evidence_link }}" target="_blank" class="small mt-3 d-inline-block text-decoration-none" style="color: var(--accent-primary);">
                                    <i class="fas fa-external-link-alt me-1"></i>View Evidence
                                </a>
                            @endif
                        </x-ui.card>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p style="color: var(--text-muted);">No achievements published yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
