@props([
    'color' => null,
    'variant' => 'solid',
])

@php
    $inlineStyle = '';
    if ($variant === 'soft' && $color) {
        $inlineStyle = "background: color-mix(in srgb, {$color} 18%, transparent); color: {$color}; border: 1px solid color-mix(in srgb, {$color} 35%, transparent);";
    } elseif ($variant === 'outline' && $color) {
        $inlineStyle = "background: transparent; color: {$color}; border: 1px solid {$color};";
    } elseif ($color) {
        $inlineStyle = "background: {$color}; color: #fff;";
    } else {
        $inlineStyle = "background: var(--accent-primary); color: #fff;";
    }
@endphp

<span {{ $attributes->merge(['class' => 'ui-badge badge']) }} style="{{ $inlineStyle }}">
    {{ $slot }}
</span>
