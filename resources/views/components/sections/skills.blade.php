@props(['section' => null, 'skills' => collect(), 'skillsByCategory' => collect(), 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-4';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'masonry' => 'ui-masonry-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-3',
    };
    $colClass = fn ($idx = 0) => match($layout) {
        'grid-2' => 'col-md-6',
        'grid-3' => 'col-lg-4 col-md-6',
        'list' => 'col-12',
        'bento' => $idx === 0 ? 'bento-span-2' : '',
        'masonry' => 'ui-masonry-item',
        'carousel' => 'ui-carousel-item',
        default => 'col-lg-3 col-md-4 col-sm-6',
    };
@endphp

@if($skills->count() > 0)
    <section id="skills" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
        <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
            <x-ui.section-header
                :title="$section->title ?? 'Skills & Technologies'"
                :subtitle="$section->subtitle ?? 'Technologies I work with and my expertise levels'"
                icon="💻" />

            @foreach($skillsByCategory as $category => $categorySkills)
                <div class="mb-4">
                    <div class="category-header mb-3">
                        <h3 class="category-title" style="color: var(--text-primary);">
                            @php $catKey = strtolower($category); @endphp
                            @if($catKey == 'backend')
                                <i class="fas fa-server category-icon"></i>
                                <span>Backend Development</span>
                            @elseif($catKey == 'frontend')
                                <i class="fas fa-palette category-icon"></i>
                                <span>Frontend Development</span>
                            @elseif($catKey == 'database')
                                <i class="fas fa-database category-icon"></i>
                                <span>Database Technologies</span>
                            @elseif($catKey == 'tools')
                                <i class="fas fa-tools category-icon"></i>
                                <span>Development Tools</span>
                            @elseif($catKey == 'framework')
                                <i class="fas fa-layer-group category-icon"></i>
                                <span>Frameworks & Libraries</span>
                            @else
                                <i class="fas fa-code category-icon"></i>
                                <span>{{ ucfirst(str_replace('_', ' ', $category)) }}</span>
                            @endif
                        </h3>
                        <div class="category-line"></div>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        @foreach($categorySkills->values() as $idx => $skill)
                            @php $ui = $skill->ui_config ?? []; @endphp
                            <div class="{{ $colClass($idx) }}">
                                <div class="skill-card" data-skill="{{ strtolower($skill->name) }}"
                                     @if(!empty($ui['accent_color'])) style="--accent-primary: {{ e($ui['accent_color']) }};" @endif>
                                    <div class="skill-card-inner">
                                        <div class="skill-card-front">
                                            <div class="skill-icon-wrapper">
                                                @if($skill->icon)
                                                    @php
                                                        $iconVal = trim($skill->icon);
                                                        $isFaClass = preg_match('/\b(fa|fas|far|fab|fal|fad)\b|\bfa-[a-z0-9-]+/i', $iconVal) === 1;
                                                    @endphp
                                                    <div class="skill-icon">
                                                        @if($isFaClass)
                                                            <i class="{{ $iconVal }}"></i>
                                                        @else
                                                            {{ $iconVal }}
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="skill-icon skill-icon-default">
                                                        @if(stripos($skill->name, 'php') !== false) 🐘
                                                        @elseif(stripos($skill->name, 'javascript') !== false) ⚡
                                                        @elseif(stripos($skill->name, 'html') !== false) 🌐
                                                        @elseif(stripos($skill->name, 'css') !== false) 🎨
                                                        @elseif(stripos($skill->name, 'mysql') !== false || stripos($skill->name, 'postgres') !== false) 🗄️
                                                        @elseif(stripos($skill->name, 'laravel') !== false) 🔥
                                                        @elseif(stripos($skill->name, 'bootstrap') !== false) 🅱️
                                                        @elseif(stripos($skill->name, 'git') !== false) 📚
                                                        @else 💻
                                                        @endif
                                                    </div>
                                                @endif
                                                <div class="skill-glow"></div>
                                            </div>

                                            <h4 class="skill-name">{{ $skill->name }}</h4>

                                            <div class="skill-level">
                                                <div class="skill-stars">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star {{ $i <= $skill->proficiency_level ? 'active' : '' }}"
                                                            style="animation-delay: {{ $i * 0.1 }}s"></i>
                                                    @endfor
                                                </div>
                                            </div>

                                            <div class="skill-progress-wrapper">
                                                <div class="skill-progress-track">
                                                    <div class="skill-progress-fill" data-width="{{ $skill->proficiency_level * 20 }}"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="skill-card-back">
                                            <div class="skill-details">
                                                <h4 class="skill-name-back">{{ $skill->name }}</h4>
                                                <p class="skill-description">
                                                    {{ $skill->description ?: 'Professional expertise in ' . $skill->name }}
                                                </p>

                                                <div class="skill-experience">
                                                    <div class="experience-item">
                                                        <i class="fas fa-clock"></i>
                                                        <span>{{ $skill->experience_text ?: ($skill->proficiency_level >= 4 ? '3+ Years Experience' : ($skill->proficiency_level >= 3 ? '2+ Years Experience' : '1+ Year Experience')) }}</span>
                                                    </div>
                                                    <div class="experience-item">
                                                        <i class="fas fa-project-diagram"></i>
                                                        <span>{{ $skill->projects_text ?: ($skill->proficiency_level >= 4 ? '10+ Projects' : ($skill->proficiency_level >= 3 ? '5+ Projects' : 'Multiple Projects')) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
