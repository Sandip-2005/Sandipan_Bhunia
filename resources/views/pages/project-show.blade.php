@extends('layout')

@section('title', $project->title . ' - Sandipan Bhunia Case Study')
@section('description', \Illuminate\Support\Str::limit(strip_tags($project->description), 155))
@section('og_type', 'article')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('projects') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glass';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
        $ui = $project->ui_config ?? [];
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <a href="{{ route('projects.index') }}" class="d-inline-flex align-items-center mb-4 text-decoration-none" style="color: var(--text-secondary);">
                <i class="fas fa-arrow-left me-2"></i>Back to All Projects
            </a>

            <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" :styles="$ui" class="mb-5">
                @if($project->image)
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="img-fluid rounded mb-4"
                         style="max-height: 400px; width: 100%; object-fit: cover;">
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <h1 class="fw-bold mb-0" style="color: var(--text-primary); font-family: var(--font-heading);">{{ $project->title }}</h1>
                    @if($project->is_featured)
                        <x-ui.badge>Featured Project</x-ui.badge>
                    @endif
                </div>

                <p class="lead mb-4" style="color: var(--text-secondary);">{{ $project->description }}</p>

                <div class="mb-4">
                    <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Technology Stack</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($project->tech_stack_array as $tech)
                            <x-ui.badge :color="$ui['badge_color'] ?? null">{{ trim($tech) }}</x-ui.badge>
                        @endforeach
                    </div>
                </div>

                @if(!empty($project->features) && is_array($project->features))
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Key Features</h5>
                        <ul class="list-unstyled row g-2">
                            @foreach($project->features as $feature)
                                <li class="col-md-6 d-flex align-items-start gap-2" style="color: var(--text-secondary);">
                                    <i class="fas fa-check-circle text-success mt-1"></i>
                                    <span>{{ is_array($feature) ? json_encode($feature) : $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-3 pt-3" style="border-top: 1px solid var(--border-color);">
                    @if($project->github_link)
                        <x-ui.button href="{{ $project->github_link }}" target="_blank">
                            <i class="fab fa-github me-2"></i>View Source Code
                        </x-ui.button>
                    @endif
                    @if($project->live_link)
                        <x-ui.button href="{{ $project->live_link }}" target="_blank" variant="outline">
                            <i class="fas fa-external-link-alt me-2"></i>Live Demo
                        </x-ui.button>
                    @endif
                </div>
            </x-ui.card>

            @if($relatedProjects->count() > 0)
                <h4 class="fw-bold mb-4" style="color: var(--text-primary);">More Projects</h4>
                <div class="row g-4">
                    @foreach($relatedProjects as $rel)
                        <div class="col-md-6">
                            <x-ui.card :variant="$variant" hover="lift" :border-style="$borderStyle">
                                <h5 class="fw-bold mb-2" style="color: var(--text-primary);">{{ $rel->title }}</h5>
                                <p class="mb-3" style="color: var(--text-secondary);">{{ Str::limit($rel->description, 110) }}</p>
                                <x-ui.button href="{{ route('projects.show', $rel) }}" variant="outline" class="mt-auto align-self-start">
                                    View Case Study
                                </x-ui.button>
                            </x-ui.card>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
