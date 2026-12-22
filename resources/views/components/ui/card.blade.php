@props([
    'variant' => 'glass',
    'hover' => 'lift',
    'borderStyle' => 'solid',
    'accent' => null,
    'styles' => [],
    'padding' => 'p-4',
])

@php
    $resolvedVariant = $styles['variant'] ?? $variant;
    $resolvedHover = $styles['hover_effect'] ?? $hover;
    $resolvedBorder = $styles['border_style'] ?? $borderStyle;
    $resolvedAccent = $styles['accent_color'] ?? $accent;

    $classes = collect([
        'ui-card',
        "ui-card--{$resolvedVariant}",
        "ui-hover--{$resolvedHover}",
        "ui-border--{$resolvedBorder}",
        $padding,
        'h-100',
        'section-animate',
    ])->filter()->implode(' ');

    $inlineStyle = '';
    if (! empty($resolvedAccent)) {
        $inlineStyle .= '--card-accent: ' . e($resolvedAccent) . '; ';
    }
    if (! empty($styles['custom_bg'])) {
        $inlineStyle .= 'background: ' . e($styles['custom_bg']) . '; ';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} @if($inlineStyle) style="{{ trim($inlineStyle) }}" @endif>
    {{ $slot }}
</div>
