@extends('layout')

@section('title', 'Skills & Technologies - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'Technical skills matrix of Sandipan Bhunia covering PHP, Laravel, MySQL, PostgreSQL, JavaScript, Bootstrap, Tailwind CSS, Git, and QA testing.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('skills') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glass';
        $hover = $modStyle['hover_effect'] ?? 'lift';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="Skills Matrix"
                subtitle="Full-stack development, databases, tooling, and quality assurance expertise"
                icon="💻" />

            <!-- Category Filter Pills -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <button type="button" class="btn btn-sm rounded-pill px-3 skill-filter active"
                    onclick="filterSkillCat('all', this)" style="background: var(--accent-primary); color: #fff;">All Categories</button>
                @foreach($skillsByCategory as $cat => $catSkills)
                    <button type="button" class="btn btn-sm rounded-pill px-3 skill-filter"
                        onclick="filterSkillCat('{{ strtolower($cat) }}', this)"
                        style="background: rgba(255,255,255,0.1); color: var(--text-primary); border: 1px solid var(--border-color);">
                        {{ $cat }} ({{ $catSkills->count() }})
                    </button>
                @endforeach
            </div>

            @foreach($skillsByCategory as $category => $categorySkills)
                <div class="mb-5 skill-cat-block" data-cat="{{ strtolower($category) }}">
                    <h3 class="fw-bold mb-3" style="color: var(--text-primary);">
                        <i class="fas fa-layer-group me-2" style="color: var(--accent-primary);"></i>{{ ucfirst($category) }}
                    </h3>
                    <div class="row g-4">
                        @foreach($categorySkills as $skill)
                            @php
                                $ui = $skill->ui_config ?? [];
                                $iconVal = trim((string) $skill->icon);
                                $isFa = $iconVal !== '' && preg_match('/\b(fa|fas|far|fab|fal|fad)\b|\bfa-[a-z0-9-]+/i', $iconVal) === 1;
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" :styles="$ui">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="fs-3" style="color: var(--accent-primary);">
                                                @if($isFa)
                                                    <i class="{{ $iconVal }}"></i>
                                                @elseif($iconVal !== '')
                                                    {{ $iconVal }}
                                                @else
                                                    <i class="fas fa-code"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h5 class="fw-bold mb-0" style="color: var(--text-primary);">{{ $skill->name }}</h5>
                                                <small style="color: var(--text-muted);">{{ $skill->proficiency_percentage }}% proficiency</small>
                                            </div>
                                        </div>
                                        <div class="text-warning small text-nowrap">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $skill->proficiency_level ? '' : 'opacity-25' }}"></i>
                                            @endfor
                                        </div>
                                    </div>

                                    <p class="small mb-3" style="color: var(--text-secondary);">
                                        {{ $skill->description ?: 'Professional expertise in ' . $skill->name }}
                                    </p>

                                    <div class="rounded-pill overflow-hidden mb-3" style="height: 8px; background: rgba(255,255,255,0.12);">
                                        <div class="h-100 rounded-pill" style="width: {{ $skill->proficiency_percentage }}%; background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));"></div>
                                    </div>

                                    <div class="d-flex justify-content-between small mt-auto" style="color: var(--text-muted);">
                                        <span><i class="fas fa-clock me-1"></i>{{ $skill->experience_text ?: '2+ Years' }}</span>
                                        <span><i class="fas fa-project-diagram me-1"></i>{{ $skill->projects_text ?: 'Multiple Projects' }}</span>
                                    </div>
                                </x-ui.card>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @push('scripts')
        <script>
            function filterSkillCat(cat, btn) {
                document.querySelectorAll('.skill-filter').forEach(b => {
                    b.style.background = 'rgba(255,255,255,0.1)';
                    b.style.color = 'var(--text-primary)';
                });
                btn.style.background = 'var(--accent-primary)';
                btn.style.color = '#fff';
                document.querySelectorAll('.skill-cat-block').forEach(block => {
                    block.style.display = (cat === 'all' || block.dataset.cat === cat) ? '' : 'none';
                });
            }
        </script>
    @endpush
@endsection
