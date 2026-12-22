@props(['section' => null, 'settings' => [], 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-3';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'masonry' => 'ui-masonry-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-4',
    };
    $itemClass = fn ($idx = 0) => match($layout) {
        'grid-2' => 'col-md-6',
        'grid-4' => 'col-lg-3 col-md-6',
        'list' => 'col-12',
        'bento' => $idx === 0 ? 'bento-span-2' : '',
        'masonry' => 'ui-masonry-item',
        'carousel' => 'ui-carousel-item',
        default => 'col-md-4',
    };
    $variant = $moduleStyle['card_variant'] ?? 'glass';
    $hover = $moduleStyle['hover_effect'] ?? 'lift';
    $borderStyle = $moduleStyle['border_style'] ?? 'solid';
@endphp

<section id="about" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
    <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
        <x-ui.section-header
            :title="$section->title ?? 'About Me'"
            :subtitle="$section->subtitle ?? 'A passionate full-stack developer with expertise in modern web technologies'" />

        <div class="{{ $wrapperClass }}">
            <div class="{{ $itemClass(0) }}">
                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-graduation-cap fa-2x animate-bounce-in" style="color: var(--accent-primary);"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Education</h5>
                    <p class="mb-3" style="color: var(--text-secondary);">Bachelor of Computer Application</p>
                    <small style="color: var(--text-muted);">Contai College (MAKAUT) | 2023 - 2026</small>
                    <div class="mt-3">
                        <x-ui.badge>SGPA: 8.86, 8.18, 7.43, 7.83</x-ui.badge>
                    </div>
                </x-ui.card>
            </div>

            <div class="{{ $itemClass(1) }}">
                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-code fa-2x text-success animate-bounce-in"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Experience</h5>
                    <p class="mb-3" style="color: var(--text-secondary);">Full Stack Development</p>
                    <small style="color: var(--text-muted);">PHP, Laravel, PostgreSQL, Modern Web Technologies</small>
                </x-ui.card>
            </div>

            <div class="{{ $itemClass(2) }}">
                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle" class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt fa-2x text-warning animate-bounce-in"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Location</h5>
                    <p class="mb-3" style="color: var(--text-secondary);">{{ $settings['location'] ?? 'Chaltatalya, Khejuri' }}</p>
                    <small style="color: var(--text-muted);">Purba Medinipur, West Bengal, India</small>
                </x-ui.card>
            </div>
        </div>
    </div>
</section>
