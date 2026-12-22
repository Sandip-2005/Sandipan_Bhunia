@props(['section' => null, 'projects' => collect(), 'allProjects' => collect(), 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-2';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'masonry' => 'ui-masonry-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-4',
    };
    $variant = $moduleStyle['card_variant'] ?? 'glass';
    $hover = $moduleStyle['hover_effect'] ?? 'lift';
    $borderStyle = $moduleStyle['border_style'] ?? 'solid';
@endphp

@if($projects->count() > 0)
    <section id="projects" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
        <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
            <x-ui.section-header
                :title="$section->title ?? 'Featured Projects'"
                :subtitle="$section->subtitle ?? 'Some of my recent work and achievements'" />

            <div class="{{ $wrapperClass }}">
                @foreach($projects as $index => $project)
                    @php
                        $ui = $project->ui_config ?? [];
                        $itemCol = match($layout) {
                            'grid-3' => 'col-lg-4 col-md-6',
                            'grid-4' => 'col-lg-3 col-md-6',
                            'list' => 'col-12',
                            'carousel' => 'ui-carousel-item',
                            'bento' => (!empty($ui['span']) ? 'bento-span-' . $ui['span'] : ($index === 0 ? 'bento-span-2' : '')),
                            'masonry' => 'ui-masonry-item',
                            default => 'col-lg-6',
                        };
                    @endphp
                    <div class="{{ $itemCol }}">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            @if($project->image)
                                <div class="mb-4">
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="img-fluid rounded"
                                        style="height: 200px; width: 100%; object-fit: cover;">
                                </div>
                            @endif

                            <h5 class="fw-bold mb-3" style="color: var(--text-primary);">{{ $project->title }}</h5>
                            <p class="mb-4" style="color: var(--text-secondary);">{{ Str::limit($project->description, 140) }}</p>

                            <div class="mb-4">
                                @foreach($project->tech_stack_array as $tech)
                                    <x-ui.badge :color="$ui['badge_color'] ?? null" class="me-2 mb-2">{{ trim($tech) }}</x-ui.badge>
                                @endforeach
                            </div>

                            <div class="d-flex align-items-center justify-content-between gap-3 mt-auto">
                                <a href="{{ route('projects.show', $project) }}" class="small fw-semibold text-decoration-none" style="color: var(--accent-primary);">
                                    <i class="fas fa-arrow-right me-1"></i>Case Study
                                </a>
                                <div class="d-flex gap-3">
                                    @if($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" class="hover-primary" style="color: var(--text-secondary);">
                                            <i class="fab fa-github fa-lg"></i>
                                        </a>
                                    @endif
                                    @if($project->live_link)
                                        <a href="{{ $project->live_link }}" target="_blank" class="hover-primary" style="color: var(--text-secondary);">
                                            <i class="fas fa-external-link-alt fa-lg"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </x-ui.card>
                    </div>
                @endforeach
            </div>

            @if($allProjects->count() > $projects->count())
                <div class="text-center mt-5">
                    <x-ui.button type="button" onclick="showAllProjects()">
                        <i class="fas fa-eye me-2"></i>View All Projects
                    </x-ui.button>
                </div>
            @endif
        </div>
    </section>
@endif
