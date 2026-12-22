<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Services\ThemeService;
use Database\Seeders\ThemeSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::orderByDesc('is_active')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('admin.themes.index', compact('themes'));
    }

    public function store(Request $request, ThemeService $themeService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $defaults = $themeService->defaultTokens();

        $theme = Theme::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => false,
            'is_default' => false,
            'light_tokens' => $defaults['light'],
            'dark_tokens' => $defaults['dark'],
            'surface_tokens' => $defaults['surface'],
            'typography_tokens' => $defaults['typography'],
            'module_styles' => [
                'about' => ['card_variant' => 'glass', 'hover_effect' => 'lift', 'border_style' => 'solid'],
                'projects' => ['card_variant' => 'glass', 'hover_effect' => 'lift', 'border_style' => 'solid'],
                'lab' => ['card_variant' => 'glow', 'hover_effect' => 'glow', 'border_style' => 'solid'],
                'skills' => ['card_variant' => 'glass', 'hover_effect' => 'lift', 'border_style' => 'solid'],
                'qa_achievements' => ['card_variant' => 'elevated', 'hover_effect' => 'lift', 'border_style' => 'solid'],
                'contact' => ['card_variant' => 'glass', 'hover_effect' => 'none', 'border_style' => 'solid'],
            ],
        ]);

        return redirect()->route('admin.themes.edit', $theme)
            ->with('success', "Theme \"{$theme->name}\" created! Customize its tokens below.");
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'light_tokens' => 'required|array',
            'dark_tokens' => 'required|array',
            'surface_tokens' => 'required|array',
            'typography_tokens' => 'required|array',
            'module_styles' => 'nullable|array',
        ]);

        $theme->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'light_tokens' => $this->sanitizeTokens($validated['light_tokens']),
            'dark_tokens' => $this->sanitizeTokens($validated['dark_tokens']),
            'surface_tokens' => $this->sanitizeTokens($validated['surface_tokens']),
            'typography_tokens' => $this->sanitizeTokens($validated['typography_tokens']),
            'module_styles' => $validated['module_styles'] ?? $theme->module_styles,
        ]);

        ThemeService::flushCache();

        if ($request->boolean('activate_now')) {
            $theme->activate();
        }

        return redirect()->route('admin.themes.edit', $theme)
            ->with('success', 'Theme updated and live cache refreshed!');
    }

    public function activate(Theme $theme)
    {
        $theme->activate();

        return redirect()->route('admin.themes.index')
            ->with('success', "Theme \"{$theme->name}\" is now live on your portfolio!");
    }

    public function duplicate(Theme $theme)
    {
        $copyName = $theme->name . ' (Copy)';
        $copy = $theme->replicate(['is_active', 'is_default', 'slug']);
        $copy->name = $copyName;
        $copy->slug = $this->uniqueSlug($copyName);
        $copy->is_active = false;
        $copy->is_default = false;
        $copy->save();

        return redirect()->route('admin.themes.edit', $copy)
            ->with('success', "Duplicated as \"{$copy->name}\".");
    }

    public function destroy(Theme $theme)
    {
        if ($theme->is_active) {
            return back()->with('error', 'Cannot delete the currently active theme. Activate another theme first.');
        }

        if ($theme->is_default) {
            return back()->with('error', 'Cannot delete the default system theme preset.');
        }

        $name = $theme->name;
        $theme->delete();

        return redirect()->route('admin.themes.index')
            ->with('success', "Theme \"{$name}\" deleted.");
    }

    public function resetDefault()
    {
        (new ThemeSeeder())->run();

        $default = Theme::where('is_default', true)->first()
            ?? Theme::where('slug', 'obsidian-glass')->first();

        if ($default) {
            $default->activate();
        }

        ThemeService::flushCache();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Reset to the default Obsidian Glass theme preset.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'theme';
        $slug = $base;
        $i = 1;
        while (Theme::where('slug', $slug)->exists()) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }

    private function sanitizeTokens(array $tokens): array
    {
        $clean = [];
        foreach ($tokens as $key => $value) {
            if (is_string($key) && str_starts_with($key, '--')) {
                $clean[$key] = trim(str_replace([';', '{', '}', '<', '>'], '', (string) $value));
            }
        }
        return $clean;
    }
}
