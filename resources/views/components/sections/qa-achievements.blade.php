@props(['section' => null, 'qaAchievements' => collect(), 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-3';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'masonry' => 'ui-masonry-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-4',
    };
    $variant = $moduleStyle['card_variant'] ?? 'elevated';
    $hover = $moduleStyle['hover_effect'] ?? 'lift';
    $borderStyle = $moduleStyle['border_style'] ?? 'solid';
@endphp

@if($qaAchievements->count() > 0)
    <section id="achievements" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
        <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
            <x-ui.section-header
                :title="$section->title ?? 'Achievements'"
                :subtitle="$section->subtitle ?? 'My accomplishments, certifications, and milestones'"
                icon="🏆" />

            <div class="{{ $wrapperClass }}">
                @foreach($qaAchievements as $index => $achievement)
                    @php
                        $ui = $achievement->ui_config ?? [];
                        $itemCol = match($layout) {
                            'grid-2' => 'col-md-6',
                            'grid-4' => 'col-lg-3 col-md-6',
                            'list' => 'col-12',
                            'carousel' => 'ui-carousel-item',
                            'masonry' => 'ui-masonry-item',
                            'bento' => (!empty($ui['span']) ? 'bento-span-' . $ui['span'] : ($index === 0 ? 'bento-span-2' : '')),
                            default => 'col-lg-4 col-md-6',
                        };
                        $badgeColor = $achievement->achievement_type === 'bug_found' ? '#ef4444' : ($achievement->achievement_type === 'automation_created' ? '#06b6d4' : '#10b981');
                    @endphp
                    <div class="{{ $itemCol }}">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3" style="font-size: 1.5rem;">{{ $achievement->tool_icon }}</div>
                                <div>
                                    <h6 class="fw-bold mb-1" style="color: var(--text-primary);">{{ $achievement->title }}</h6>
                                    <x-ui.badge :color="$ui['badge_color'] ?? $badgeColor">
                                        {{ ucfirst(str_replace('_', ' ', $achievement->achievement_type)) }}
                                    </x-ui.badge>
                                </div>
                            </div>

                            <p class="mb-4" style="color: var(--text-secondary);">{{ $achievement->description }}</p>

                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="d-block" style="color: var(--text-muted);">Tool Used</small>
                                    <strong style="color: var(--text-primary);">{{ $achievement->tool_used }}</strong>
                                </div>
                                @if($achievement->bugs_found > 0)
                                    <div class="col-6">
                                        <small class="d-block" style="color: var(--text-muted);">Bugs Found</small>
                                        <strong class="text-danger">{{ $achievement->bugs_found }}</strong>
                                    </div>
                                @endif
                            </div>

                            <div class="text-center">
                                <small style="color: var(--text-muted);">{{ $achievement->achievement_date->format('M Y') }}</small>
                            </div>

                            @if($achievement->impact)
                                <div class="mt-3 impact-callout">
                                    <i class="fas fa-chart-line me-2"></i>{{ $achievement->impact }}
                                </div>
                            @endif
                        </x-ui.card>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
