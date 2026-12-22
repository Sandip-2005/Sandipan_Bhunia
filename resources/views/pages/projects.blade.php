@extends('layout')

@section('title', 'Projects - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'Explore full-stack Laravel, PHP, MySQL, and PostgreSQL web applications built by Sandipan Bhunia, including E-Billing POS and Online Voting systems.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('projects') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glass';
        $hover = $modStyle['hover_effect'] ?? 'lift';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="Projects Portfolio"
                subtitle="Full-stack web applications, dashboards, and systems I have built"
                icon="🚀" />

            <!-- Search & Tech Filter Bar -->
            <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <input type="text" id="projectSearch" oninput="filterProjects()"
                            class="form-control bg-transparent border-secondary"
                            style="color: var(--text-primary);"
                            placeholder="Search projects by title or description...">
                    </div>
                    <div class="col-md-7 d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill active"
                            data-tech="all" onclick="setTechFilter('all', this)"
                            style="background: var(--accent-primary); color: #fff;">All</button>
                        @foreach($availableTechs as $tech)
                            <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill"
                                data-tech="{{ strtolower($tech) }}" onclick="setTechFilter('{{ strtolower($tech) }}', this)"
                                style="background: rgba(255,255,255,0.1); color: var(--text-primary); border: 1px solid var(--border-color);">
                                {{ $tech }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </x-ui.card>

            <!-- Projects Grid -->
            <div class="row g-4" id="projectsGrid">
                @forelse($allProjects as $project)
                    @php
                        $ui = $project->ui_config ?? [];
                        $techData = strtolower(implode('|', array_map('trim', $project->tech_stack_array)));
                    @endphp
                    <div class="col-lg-6 project-item"
                         data-title="{{ strtolower($project->title) }}"
                         data-desc="{{ strtolower($project->description) }}"
                         data-techs="{{ $techData }}">
                        <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                            @if($project->image)
                                <div class="mb-4">
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="img-fluid rounded"
                                        style="height: 220px; width: 100%; object-fit: cover;">
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                                <h4 class="fw-bold mb-0" style="color: var(--text-primary);">{{ $project->title }}</h4>
                                @if($project->is_featured)
                                    <x-ui.badge>Featured</x-ui.badge>
                                @endif
                            </div>

                            <p class="mb-4" style="color: var(--text-secondary);">{{ $project->description }}</p>

                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach($project->tech_stack_array as $tech)
                                    <x-ui.badge variant="soft" :color="$ui['badge_color'] ?? '#818cf8'">{{ trim($tech) }}</x-ui.badge>
                                @endforeach
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-auto pt-3" style="border-top: 1px solid var(--border-color);">
                                <x-ui.button href="{{ route('projects.show', $project) }}" variant="outline">
                                    <i class="fas fa-arrow-right me-2"></i>Case Study
                                </x-ui.button>
                                <div class="d-flex gap-3">
                                    @if($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" style="color: var(--text-secondary);" title="GitHub">
                                            <i class="fab fa-github fa-lg"></i>
                                        </a>
                                    @endif
                                    @if($project->live_link)
                                        <a href="{{ $project->live_link }}" target="_blank" style="color: var(--text-secondary);" title="Live Demo">
                                            <i class="fas fa-external-link-alt fa-lg"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </x-ui.card>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p style="color: var(--text-muted);">No projects published yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            let activeTech = 'all';
            function setTechFilter(tech, btn) {
                activeTech = tech;
                document.querySelectorAll('.filter-pill').forEach(p => {
                    p.style.background = 'rgba(255,255,255,0.1)';
                    p.style.color = 'var(--text-primary)';
                });
                btn.style.background = 'var(--accent-primary)';
                btn.style.color = '#fff';
                filterProjects();
            }
            function filterProjects() {
                const q = (document.getElementById('projectSearch').value || '').toLowerCase().trim();
                document.querySelectorAll('.project-item').forEach(el => {
                    const matchQ = !q || el.dataset.title.includes(q) || el.dataset.desc.includes(q);
                    const techs = (el.dataset.techs || '').split('|');
                    const matchT = activeTech === 'all' || techs.includes(activeTech);
                    el.style.display = (matchQ && matchT) ? '' : 'none';
                });
            }
        </script>
    @endpush
@endsection
