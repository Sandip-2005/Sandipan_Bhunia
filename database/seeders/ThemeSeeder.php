<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Seed 12 modern, visually distinct portfolio theme presets.
     */
    public function run(): void
    {
        $presets = [
            $this->preset(
                'Complete Preset 1', 'obsidian-lavender',
                'Complete Preset 1 — Obsidian Lavender dark-grid canvas (#0D0D0F) with pastel periwinkle, lavender, and warm peach gradients.',
                false, false,
                ['#F8F7FA', '#FFFFFF', '#FFFFFF', '#0D0D0F', '#52525B', '#71717A', '#8B8BFF', '#FFD6BA', 'rgba(13, 13, 15, 0.10)', '#F8F7FA', '#F1EFF6'],
                ['#0D0D0F', '#141418', '#141418', '#FFFFFF', '#A1A1AA', '#71717A', '#8B8BFF', '#FFD6BA', 'rgba(255, 255, 255, 0.08)', '#0D0D0F', '#141418'],
                ['16px', '12px', '0 12px 36px rgba(0, 0, 0, 0.45)', '1px', '1', '9999px', 'translateY(-4px)'],
                ["'Plus Jakarta Sans', 'Inter', system-ui, sans-serif", "'Plus Jakarta Sans', 'Inter', system-ui, sans-serif", '1'],
                'elevated', 'lift'
            ),
            $this->preset(
                'Obsidian Glass', 'obsidian-glass',
                'Deep indigo glassmorphism with vibrant violet-pink accents, frosted blur cards, and smooth lift micro-interactions.',
                true, true,
                ['#667eea', '#764ba2', 'rgba(255, 255, 255, 0.22)', '#ffffff', 'rgba(255, 255, 255, 0.85)', 'rgba(255, 255, 255, 0.65)', '#6366f1', '#ec4899', 'rgba(255, 255, 255, 0.22)', '#667eea', '#f5576c'],
                ['#0f172a', '#1e1b4b', 'rgba(255, 255, 255, 0.07)', '#f8fafc', 'rgba(248, 250, 252, 0.82)', '#94a3b8', '#818cf8', '#f472b6', 'rgba(255, 255, 255, 0.12)', '#0f172a', '#312e81'],
                ['20px', '20px', '0 10px 40px rgba(0, 0, 0, 0.22)', '1px', '1', '9999px', 'translateY(-6px)'],
                ["'Inter', 'Segoe UI', system-ui, sans-serif", "'Inter', 'Segoe UI', system-ui, sans-serif", '1'],
                'glass', 'lift'
            ),
            $this->preset(
                'Minimal Editorial', 'minimal-editorial',
                'Refined monochrome aesthetic with crisp hairline borders, generous whitespace, and understated serif headings.',
                false, false,
                ['#f8fafc', '#e2e8f0', 'rgba(255, 255, 255, 0.94)', '#0f172a', '#334155', '#64748b', '#0f172a', '#2563eb', 'rgba(15, 23, 42, 0.14)', '#f1f5f9', '#e2e8f0'],
                ['#09090b', '#18181b', 'rgba(24, 24, 27, 0.9)', '#fafafa', '#d4d4d8', '#a1a1aa', '#fafafa', '#60a5fa', 'rgba(250, 250, 250, 0.14)', '#09090b', '#18181b'],
                ['8px', '0px', '0 1px 3px rgba(0, 0, 0, 0.08)', '1px', '1', '6px', 'translateY(-2px)'],
                ["'Playfair Display', Georgia, serif", "'Inter', system-ui, sans-serif", '1'],
                'minimal', 'lift'
            ),
            $this->preset(
                'Cyber Bento', 'cyber-bento',
                'High-contrast neon cyan and emerald accents on obsidian slate with bold borders and ambient glow cards.',
                false, false,
                ['#0b1120', '#111827', 'rgba(15, 23, 42, 0.85)', '#f1f5f9', '#cbd5e1', '#94a3b8', '#06b6d4', '#10b981', 'rgba(6, 182, 212, 0.35)', '#0b1120', '#0f766e'],
                ['#020617', '#0f172a', 'rgba(15, 23, 42, 0.78)', '#f8fafc', '#cbd5e1', '#64748b', '#22d3ee', '#34d399', 'rgba(34, 211, 238, 0.28)', '#020617', '#115e59'],
                ['16px', '14px', '0 0 28px rgba(6, 182, 212, 0.16)', '1px', '1', '10px', 'translateY(-5px) scale(1.01)'],
                ["'Space Grotesk', 'Inter', sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glow', 'glow'
            ),
            $this->preset(
                'Complete Preset 2', 'midnight-aurora',
                'Complete Preset 2 — Midnight Aurora blend of emerald teal, arctic cyan, and deep twilight violet with silky frosted surfaces.',
                false, false,
                ['#0f2027', '#203a43', 'rgba(255, 255, 255, 0.12)', '#f0fdfa', '#ccfbf1', '#99f6e4', '#14b8a6', '#a855f7', 'rgba(94, 234, 212, 0.28)', '#0f2027', '#2c5364'],
                ['#042f2e', '#134e4a', 'rgba(19, 78, 74, 0.38)', '#f0fdfa', '#99f6e4', '#5eead4', '#2dd4bf', '#c084fc', 'rgba(45, 212, 191, 0.25)', '#020617', '#3b0764'],
                ['22px', '22px', '0 12px 40px rgba(20, 184, 166, 0.18)', '1px', '1', '9999px', 'translateY(-6px)'],
                ["'Space Grotesk', 'Inter', sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glass', 'glow'
            ),
            $this->preset(
                'Complete Preset 3', 'sunset-ember',
                'Complete Preset 3 — Sunset Ember warm dusk gradient with coral orange, golden amber, and deep plum shadows.',
                false, false,
                ['#ff6b6b', '#feca57', 'rgba(255, 255, 255, 0.24)', '#ffffff', 'rgba(255, 255, 255, 0.9)', 'rgba(255, 255, 255, 0.72)', '#f97316', '#e11d48', 'rgba(255, 255, 255, 0.28)', '#ff512f', '#dd2476'],
                ['#1c0d18', '#4a1942', 'rgba(255, 255, 255, 0.08)', '#fff7ed', '#fed7aa', '#fdba74', '#fb923c', '#f43f5e', 'rgba(251, 146, 60, 0.25)', '#1f0c18', '#7c2d12'],
                ['24px', '18px', '0 14px 42px rgba(249, 115, 22, 0.22)', '1px', '1', '9999px', 'translateY(-6px)'],
                ["'Space Grotesk', 'Inter', sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glass', 'lift'
            ),
            $this->preset(
                'Complete Preset 4', 'royal-velvet',
                'Complete Preset 4 — Royal Velvet deep purple and midnight navy paired with warm antique gold accents and elevated cards.',
                false, false,
                ['#2e1065', '#4c1d95', 'rgba(255, 255, 255, 0.12)', '#faf5ff', '#e9d5ff', '#c4b5fd', '#eab308', '#a855f7', 'rgba(234, 179, 8, 0.35)', '#1e1b4b', '#581c87'],
                ['#0d0618', '#1e1033', 'rgba(88, 28, 135, 0.25)', '#fefce8', '#e9d5ff', '#a78bfa', '#facc15', '#c084fc', 'rgba(250, 204, 21, 0.25)', '#090312', '#3b0764'],
                ['16px', '16px', '0 18px 48px rgba(0, 0, 0, 0.4)', '1px', '1', '12px', 'translateY(-5px)'],
                ["'Playfair Display', Georgia, serif", "'Inter', system-ui, sans-serif", '1'],
                'elevated', 'lift'
            ),
            $this->preset(
                'Complete Preset 5', 'nordic-frost',
                'Complete Preset 5 — Nordic Frost clean Scandinavian ice-blue palette with airy frosted glass cards and crisp sapphire typography.',
                false, false,
                ['#e0f2fe', '#bae6fd', 'rgba(255, 255, 255, 0.78)', '#0c4a6e', '#0369a1', '#475569', '#0284c7', '#6366f1', 'rgba(2, 132, 199, 0.2)', '#e0f2fe', '#f0f9ff'],
                ['#0c192c', '#162a45', 'rgba(255, 255, 255, 0.07)', '#e0f2fe', '#bae6fd', '#7dd3fc', '#38bdf8', '#818cf8', 'rgba(56, 189, 248, 0.22)', '#081221', '#0f2942'],
                ['18px', '18px', '0 8px 30px rgba(2, 132, 199, 0.14)', '1px', '1', '14px', 'translateY(-4px)'],
                ["'Inter', system-ui, sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glass', 'lift'
            ),
            $this->preset(
                'Complete Preset 6', 'matrix-terminal',
                'Complete Preset 6 — Matrix Terminal retro console aesthetic with phosphor emerald accents on pitch black and glowing borders.',
                false, false,
                ['#020d06', '#052e16', 'rgba(5, 46, 22, 0.65)', '#dcfce7', '#86efac', '#4ade80', '#22c55e', '#10b981', 'rgba(34, 197, 94, 0.4)', '#000000', '#064e3b'],
                ['#000000', '#022c22', 'rgba(2, 44, 34, 0.72)', '#ecfdf5', '#6ee7b7', '#34d399', '#4ade80', '#2dd4bf', 'rgba(74, 222, 128, 0.35)', '#000000', '#064e3b'],
                ['4px', '4px', '0 0 20px rgba(34, 197, 94, 0.22)', '1px', '1', '4px', 'translateY(-3px)'],
                ["'Space Grotesk', monospace", "'Inter', monospace", '1'],
                'glow', 'glow'
            ),
            $this->preset(
                'Complete Preset 7', 'neubrutalism-pop',
                'Complete Preset 7 — Neubrutalism Pop bold ink borders, hard offset shadows, and vibrant canary/pink accents.',
                false, false,
                ['#fef08a', '#fbcfe8', '#ffffff', '#0f172a', '#1e293b', '#475569', '#ec4899', '#2563eb', '#0f172a', '#fef08a', '#bae6fd'],
                ['#18181b', '#27272a', '#09090b', '#fafafa', '#e4e4e7', '#a1a1aa', '#facc15', '#ec4899', '#facc15', '#18181b', '#27272a'],
                ['10px', '0px', '6px 6px 0 #0f172a', '3px', '1', '8px', 'translate(-3px, -3px)'],
                ["'Space Grotesk', 'Inter', sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'neo', 'lift'
            ),
            $this->preset(
                'Complete Preset 8', 'crimson-noir',
                'Complete Preset 8 — Crimson Noir dramatic obsidian black paired with sharp ruby-red highlights.',
                false, false,
                ['#18181b', '#27272a', 'rgba(24, 24, 27, 0.85)', '#fafafa', '#e4e4e7', '#a1a1aa', '#ef4444', '#f43f5e', 'rgba(239, 68, 68, 0.35)', '#09090b', '#450a0a'],
                ['#09090b', '#18181b', 'rgba(15, 15, 18, 0.9)', '#ffffff', '#d4d4d8', '#a1a1aa', '#f87171', '#fb7185', 'rgba(248, 113, 113, 0.3)', '#000000', '#3b0a0a'],
                ['12px', '10px', '0 12px 36px rgba(239, 68, 68, 0.16)', '1px', '1', '8px', 'translateY(-5px)'],
                ["'Space Grotesk', 'Inter', sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glow', 'tilt'
            ),
            $this->preset(
                'Complete Preset 9', 'matcha-zen',
                'Complete Preset 9 — Matcha Zen calm organic palette with sage matcha greens, soft stone surfaces, and gentle shadows.',
                false, false,
                ['#ecfccb', '#d9f99d', 'rgba(255, 255, 255, 0.82)', '#1a2e05', '#365314', '#4d7c0f', '#4d7c0f', '#0d9488', 'rgba(77, 124, 15, 0.22)', '#f7fee7', '#d1fae5'],
                ['#0f1c0f', '#1a2e1a', 'rgba(26, 46, 26, 0.72)', '#ecfccb', '#bef264', '#a3e635', '#84cc16', '#2dd4bf', 'rgba(132, 204, 22, 0.24)', '#0a140a', '#134e4a'],
                ['20px', '14px', '0 10px 30px rgba(77, 124, 15, 0.12)', '1px', '1', '14px', 'translateY(-4px)'],
                ["'Playfair Display', Georgia, serif", "'Inter', system-ui, sans-serif", '1'],
                'minimal', 'lift'
            ),
            $this->preset(
                'Complete Preset 10', 'oceanic-depth',
                'Complete Preset 10 — Oceanic Depth deep marine navy, bioluminescent aqua, and sapphire wave gradients.',
                false, false,
                ['#0c4a6e', '#0369a1', 'rgba(255, 255, 255, 0.15)', '#f0f9ff', '#e0f2fe', '#bae6fd', '#0ea5e9', '#38bdf8', 'rgba(186, 230, 253, 0.28)', '#082f49', '#0284c7'],
                ['#020617', '#082f49', 'rgba(8, 47, 73, 0.55)', '#f0f9ff', '#bae6fd', '#7dd3fc', '#38bdf8', '#22d3ee', 'rgba(56, 189, 248, 0.25)', '#020617', '#0c4a6e'],
                ['18px', '18px', '0 14px 40px rgba(14, 165, 233, 0.2)', '1px', '1', '9999px', 'translateY(-6px)'],
                ["'Inter', system-ui, sans-serif", "'Inter', system-ui, sans-serif", '1'],
                'glass', 'glow'
            ),
        ];

        $hasActive = Theme::where('is_active', true)->exists();

        foreach ($presets as $preset) {
            $data = $preset;
            if ($hasActive) {
                unset($data['is_active']);
            }
            Theme::updateOrCreate(['slug' => $preset['slug']], $data);
        }
    }

    private function preset(
        string $name,
        string $slug,
        string $description,
        bool $isActive,
        bool $isDefault,
        array $light,
        array $dark,
        array $surface,
        array $typo,
        string $cardVariant,
        string $hoverEffect
    ): array {
        $colorKeys = [
            '--bg-primary', '--bg-secondary', '--surface-card',
            '--text-primary', '--text-secondary', '--text-muted',
            '--accent-primary', '--accent-secondary', '--border-color',
            '--gradient-start', '--gradient-end',
        ];
        $surfaceKeys = [
            '--card-radius', '--card-blur', '--card-shadow',
            '--card-border-width', '--card-opacity', '--btn-radius', '--hover-transform',
        ];
        $typoKeys = ['--font-heading', '--font-body', '--font-scale'];

        $defaultModule = ['card_variant' => $cardVariant, 'hover_effect' => $hoverEffect, 'border_style' => 'solid'];

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'is_active' => $isActive,
            'is_default' => $isDefault,
            'light_tokens' => array_combine($colorKeys, $light),
            'dark_tokens' => array_combine($colorKeys, $dark),
            'surface_tokens' => array_combine($surfaceKeys, $surface),
            'typography_tokens' => array_combine($typoKeys, $typo),
            'module_styles' => [
                'about' => $defaultModule,
                'projects' => $defaultModule,
                'lab' => $defaultModule,
                'skills' => $defaultModule,
                'qa_achievements' => $defaultModule,
                'contact' => ['card_variant' => $cardVariant, 'hover_effect' => 'none', 'border_style' => 'solid'],
            ],
        ];
    }
}
