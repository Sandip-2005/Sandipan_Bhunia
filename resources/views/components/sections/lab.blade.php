@props(['section' => null, 'upcomingProjects' => collect(), 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-2';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'masonry' => 'ui-masonry-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-4',
    };
    $variant = $moduleStyle['card_variant'] ?? 'glow';
    $hover = $moduleStyle['hover_effect'] ?? 'glow';
    $borderStyle = $moduleStyle['border_style'] ?? 'solid';
@endphp

@if($upcomingProjects->count() > 0)
    <section id="upcoming" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
        <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
            <x-ui.section-header
                :title="$section->title ?? 'In the Lab'"
                :subtitle="$section->subtitle ?? 'Projects currently in development'"
                icon="🧪" />

            <div class="{{ $wrapperClass }}">
                @foreach($upcomingProjects as $index => $project)
                    @php
                        $ui = $project->ui_config ?? [];
                        $itemCol = match($layout) {
                            'grid-3' => 'col-lg-4 col-md-6',
                            'grid-4' => 'col-lg-3 col-md-6',
                            'list' => 'col-12',
                            'carousel' => 'ui-carousel-item',
                            'masonry' => 'ui-masonry-item',
                            'bento' => (!empty($ui['span']) ? 'bento-span-' . $ui['span'] : ($index === 0 ? 'bento-span-2' : '')),
                            default => 'col-md-6',
                        };
                        $statusBadgeColor = $project->status === 'in_progress' ? '#f59e0b' : ($project->status === 'planning' ? '#06b6d4' : '#64748b');
                    @endphp
                    <div class="{{ $itemCol }}">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                                <h5 class="fw-bold mb-0" style="color: var(--text-primary);">{{ $project->title }}</h5>
                                <x-ui.badge :color="$ui['badge_color'] ?? $statusBadgeColor">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </x-ui.badge>
                            </div>

                            <p class="mb-4" style="color: var(--text-secondary);">{{ $project->description }}</p>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <small style="color: var(--text-muted);">Progress</small>
                                    <small style="color: var(--text-secondary);">{{ $project->progress_percentage }}%</small>
                                </div>
                                <div class="skill-progress">
                                    <div class="skill-progress-bar" data-width="{{ $project->progress_percentage }}"></div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3" style="color: var(--text-muted);">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <small>Expected: {{ $project->expected_completion->format('M Y') }}</small>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach($project->tech_stack_array as $tech)
                                    <x-ui.badge variant="soft" :color="$ui['accent_color'] ?? '#94a3b8'">{{ trim($tech) }}</x-ui.badge>
                                @endforeach
                            </div>
                        </x-ui.card>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
