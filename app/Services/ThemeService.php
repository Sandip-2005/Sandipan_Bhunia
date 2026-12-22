<?php

namespace App\Services;

use App\Models\PageSection;
use App\Models\Theme;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ThemeService
{
    public const CACHE_KEY_THEME = 'portfolio.active_theme';
    public const CACHE_KEY_CSS = 'portfolio.active_theme_css';
    public const CACHE_KEY_SECTIONS = 'portfolio.active_page_sections';

    /**
     * Get the currently active theme (cached forever until updated/deleted).
     */
    public function getActiveTheme(): ?Theme
    {
        try {
            if (! Schema::hasTable('themes')) {
                return null;
            }

            return Cache::rememberForever(self::CACHE_KEY_THEME, function () {
                return Theme::where('is_active', true)->first()
                    ?? Theme::where('is_default', true)->first()
                    ?? Theme::first();
            });
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Get active page sections ordered by sort_order (cached forever).
     */
    public function getActiveSections(): Collection
    {
        try {
            if (! Schema::hasTable('page_sections')) {
                return collect();
            }

            return Cache::rememberForever(self::CACHE_KEY_SECTIONS, function () {
                return PageSection::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            });
        } catch (\Throwable) {
            return collect();
        }
    }

    /**
     * Compile the active theme's design tokens into CSS custom properties.
     */
    public function getCompiledCss(): string
    {
        try {
            if (! Schema::hasTable('themes')) {
                return $this->compileTokensCss($this->defaultTokens());
            }

            return Cache::rememberForever(self::CACHE_KEY_CSS, function () {
                $theme = $this->getActiveTheme();

                if (! $theme) {
                    return $this->compileTokensCss($this->defaultTokens());
                }

                return $this->compileTokensCss([
                    'light' => $theme->light_tokens ?? [],
                    'dark' => $theme->dark_tokens ?? [],
                    'surface' => $theme->surface_tokens ?? [],
                    'typography' => $theme->typography_tokens ?? [],
                ]);
            });
        } catch (\Throwable) {
            return $this->compileTokensCss($this->defaultTokens());
        }
    }

    /**
     * Resolve global module style (card_variant, hover_effect, border_style).
     */
    public function getModuleStyle(string $module): array
    {
        $theme = $this->getActiveTheme();

        if (! $theme) {
            return [
                'card_variant' => 'glass',
                'hover_effect' => 'lift',
                'border_style' => 'solid',
            ];
        }

        return $theme->getModuleStyle($module);
    }

    /**
     * Flush cached active theme and compiled CSS.
     */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY_THEME);
        Cache::forget(self::CACHE_KEY_CSS);
    }

    /**
     * Flush cached active page sections.
     */
    public static function flushSectionsCache(): void
    {
        Cache::forget(self::CACHE_KEY_SECTIONS);
    }

    /**
     * Compile associative token arrays into safe CSS variable declarations.
     */
    public function compileTokensCss(array $tokenGroups): string
    {
        $light = array_merge($this->defaultTokens()['light'], $tokenGroups['light'] ?? []);
        $dark = array_merge($this->defaultTokens()['dark'], $tokenGroups['dark'] ?? []);
        $surface = array_merge($this->defaultTokens()['surface'], $tokenGroups['surface'] ?? []);
        $typography = array_merge($this->defaultTokens()['typography'], $tokenGroups['typography'] ?? []);

        $rootDeclarations = $this->formatDeclarations(array_merge($light, $surface, $typography));
        $darkDeclarations = $this->formatDeclarations($dark);

        $lAccent1 = $this->sanitizeValue((string) ($light['--accent-primary'] ?? '#8B8BFF'));
        $lAccent2 = $this->sanitizeValue((string) ($light['--accent-secondary'] ?? '#FFD6BA'));
        $lBg1 = $this->sanitizeValue((string) ($light['--bg-primary'] ?? '#F8F7FA'));
        $lBg2 = $this->sanitizeValue((string) ($light['--bg-secondary'] ?? '#FFFFFF'));
        $lBorder = $this->sanitizeValue((string) ($light['--border-color'] ?? 'rgba(13,13,15,0.1)'));

        $dAccent1 = $this->sanitizeValue((string) ($dark['--accent-primary'] ?? '#8B8BFF'));
        $dAccent2 = $this->sanitizeValue((string) ($dark['--accent-secondary'] ?? '#FFD6BA'));
        $dBg1 = $this->sanitizeValue((string) ($dark['--bg-primary'] ?? '#0D0D0F'));
        $dBg2 = $this->sanitizeValue((string) ($dark['--bg-secondary'] ?? '#141418'));
        $dBorder = $this->sanitizeValue((string) ($dark['--border-color'] ?? 'rgba(255,255,255,0.08)'));

        $lightExtras = "    --gradient-accent: linear-gradient(135deg, {$lAccent1} 0%, {$lAccent2} 100%);\n"
            . "    --gradient-accent-rev: linear-gradient(135deg, {$lAccent2} 0%, {$lAccent1} 100%);\n"
            . "    --gradient-bar: linear-gradient(90deg, {$lAccent1} 0%, {$lAccent2} 100%);\n"
            . "    --accent-start: {$lAccent1};\n"
            . "    --accent-mid: {$lAccent2};\n"
            . "    --accent-end: {$lAccent2};\n"
            . "    --border-hairline: {$lBorder};\n"
            . "    --border-strong: {$lBorder};\n"
            . "    --bg-elevated: {$lBg2};\n"
            . "    --nav-bg: color-mix(in srgb, {$lBg1} 82%, transparent);\n"
            . "    --primary-color: {$lAccent1};\n"
            . "    --secondary-color: {$lAccent2};\n"
            . "    --light-bg: {$lBg1};\n"
            . "    --light-card-bg: {$lBg2};\n";

        $darkExtras = "    --gradient-accent: linear-gradient(135deg, {$dAccent1} 0%, {$dAccent2} 100%);\n"
            . "    --gradient-accent-rev: linear-gradient(135deg, {$dAccent2} 0%, {$dAccent1} 100%);\n"
            . "    --gradient-bar: linear-gradient(90deg, {$dAccent1} 0%, {$dAccent2} 100%);\n"
            . "    --accent-start: {$dAccent1};\n"
            . "    --accent-mid: {$dAccent2};\n"
            . "    --accent-end: {$dAccent2};\n"
            . "    --border-hairline: {$dBorder};\n"
            . "    --border-strong: {$dBorder};\n"
            . "    --bg-elevated: {$dBg2};\n"
            . "    --nav-bg: color-mix(in srgb, {$dBg1} 82%, transparent);\n"
            . "    --primary-color: {$dAccent1};\n"
            . "    --secondary-color: {$dAccent2};\n"
            . "    --dark-bg: {$dBg1};\n"
            . "    --dark-card-bg: {$dBg2};\n";

        return ":root, [data-theme=\"light\"] {\n{$rootDeclarations}{$lightExtras}}\n\n"
            . "[data-theme=\"dark\"], body.dark-mode {\n{$darkDeclarations}{$darkExtras}}\n";
    }

    /**
     * Format an array of CSS custom properties safely.
     */
    private function formatDeclarations(array $tokens): string
    {
        $lines = '';
        foreach ($tokens as $key => $value) {
            if (! is_string($key) || ! str_starts_with($key, '--')) {
                continue;
            }
            $safeKey = preg_replace('/[^a-zA-Z0-9\-_]/', '', $key);
            $safeVal = $this->sanitizeValue((string) $value);
            $lines .= "    {$safeKey}: {$safeVal};\n";
        }
        return $lines;
    }

    /**
     * Strip characters that could break out of a CSS declaration.
     */
    private function sanitizeValue(string $value): string
    {
        return trim(str_replace([';', '{', '}', '<', '>'], '', $value));
    }

    /**
     * Safe fallback tokens if the database is not yet migrated or empty.
     */
    public function defaultTokens(): array
    {
        return [
            'light' => [
                '--bg-primary' => '#667eea',
                '--bg-secondary' => '#764ba2',
                '--surface-card' => 'rgba(255, 255, 255, 0.22)',
                '--text-primary' => '#ffffff',
                '--text-secondary' => 'rgba(255, 255, 255, 0.85)',
                '--text-muted' => 'rgba(255, 255, 255, 0.65)',
                '--accent-primary' => '#6366f1',
                '--accent-secondary' => '#ec4899',
                '--border-color' => 'rgba(255, 255, 255, 0.22)',
                '--gradient-start' => '#667eea',
                '--gradient-end' => '#f5576c',
            ],
            'dark' => [
                '--bg-primary' => '#0f172a',
                '--bg-secondary' => '#1e1b4b',
                '--surface-card' => 'rgba(255, 255, 255, 0.07)',
                '--text-primary' => '#f8fafc',
                '--text-secondary' => 'rgba(248, 250, 252, 0.82)',
                '--text-muted' => '#94a3b8',
                '--accent-primary' => '#818cf8',
                '--accent-secondary' => '#f472b6',
                '--border-color' => 'rgba(255, 255, 255, 0.12)',
                '--gradient-start' => '#0f172a',
                '--gradient-end' => '#312e81',
            ],
            'surface' => [
                '--card-radius' => '20px',
                '--card-blur' => '20px',
                '--card-shadow' => '0 10px 40px rgba(0, 0, 0, 0.22)',
                '--card-border-width' => '1px',
                '--card-opacity' => '1',
                '--btn-radius' => '9999px',
                '--hover-transform' => 'translateY(-6px)',
            ],
            'typography' => [
                '--font-heading' => "'Inter', 'Segoe UI', system-ui, sans-serif",
                '--font-body' => "'Inter', 'Segoe UI', system-ui, sans-serif",
                '--font-scale' => '1',
            ],
        ];
    }
}
