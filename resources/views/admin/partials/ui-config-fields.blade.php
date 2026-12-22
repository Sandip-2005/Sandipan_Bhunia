@php
    $uiConfig = $uiConfig ?? [];
@endphp

<details class="mt-6 rounded-xl border border-indigo-500/30 bg-indigo-500/5 p-4">
    <summary class="cursor-pointer font-semibold text-sm text-indigo-300 select-none">
        <i class="fas fa-palette mr-2"></i>Custom Card Design (Optional Override)
    </summary>
    <p class="text-xs text-gray-400 mt-1 mb-4">Leave blank to inherit the active theme's global style for this module.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs text-gray-400 mb-1">Card Variant</label>
            <select name="ui_config[variant]" class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm text-white">
                <option value="">Use Global Theme</option>
                @foreach(['glass', 'neo', 'minimal', 'glow', 'elevated'] as $variant)
                    <option value="{{ $variant }}" {{ ($uiConfig['variant'] ?? '') === $variant ? 'selected' : '' }}>{{ ucfirst($variant) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1">Hover Animation</label>
            <select name="ui_config[hover_effect]" class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm text-white">
                <option value="">Use Global Theme</option>
                @foreach(['lift', 'glow', 'tilt', 'none'] as $hover)
                    <option value="{{ $hover }}" {{ ($uiConfig['hover_effect'] ?? '') === $hover ? 'selected' : '' }}>{{ ucfirst($hover) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1">Bento Grid Span</label>
            <select name="ui_config[span]" class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm text-white">
                <option value="">Default (1 column)</option>
                <option value="2" {{ ($uiConfig['span'] ?? '') == '2' ? 'selected' : '' }}>Wide (2 columns)</option>
                <option value="3" {{ ($uiConfig['span'] ?? '') == '3' ? 'selected' : '' }}>Full (3 columns)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1">Accent Color Override</label>
            <input type="text" name="ui_config[accent_color]" value="{{ $uiConfig['accent_color'] ?? '' }}" placeholder="#06b6d4"
                class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm font-mono text-white">
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1">Badge Color Override</label>
            <input type="text" name="ui_config[badge_color]" value="{{ $uiConfig['badge_color'] ?? '' }}" placeholder="#ec4899"
                class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm font-mono text-white">
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1">Custom Card Background</label>
            <input type="text" name="ui_config[custom_bg]" value="{{ $uiConfig['custom_bg'] ?? '' }}" placeholder="rgba(15, 23, 42, 0.85)"
                class="w-full px-3 py-2 rounded-lg bg-gray-900 border border-white/10 text-sm font-mono text-white">
        </div>
    </div>
</details>
