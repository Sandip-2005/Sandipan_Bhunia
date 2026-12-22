@props([
    'title',
    'subtitle' => null,
    'icon' => null,
    'align' => 'center',
])

<div {{ $attributes->merge(['class' => "mb-5 text-{$align}"]) }}>
    <h2 class="display-5 fw-bold mb-3 section-title" style="color: var(--text-primary); font-family: var(--font-heading);">
        @if($icon)
            <span class="me-2">{{ $icon }}</span>
        @endif
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="lead mb-0" style="color: var(--text-secondary);">
            {{ $subtitle }}
        </p>
    @endif
</div>
