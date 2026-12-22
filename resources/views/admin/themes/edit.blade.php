@extends('admin.layout')

@section('title', 'Customize Theme - ' . $theme->name)
@section('page-title', 'Customize: ' . $theme->name)
@section('page-description', 'Edit Light/Dark palettes, surfaces, typography, and global module card styles with real-time live preview')

@section('content')
    @php
        $light = $theme->light_tokens ?? [];
        $dark = $theme->dark_tokens ?? [];
        $surface = $theme->surface_tokens ?? [];
        $typo = $theme->typography_tokens ?? [];
        $modules = $theme->module_styles ?? [];

        $colorFields = [
            '--bg-primary' => 'Background Primary',
            '--bg-secondary' => 'Background Secondary',
            '--surface-card' => 'Card Surface',
            '--text-primary' => 'Text Primary',
            '--text-secondary' => 'Text Secondary',
            '--text-muted' => 'Text Muted',
            '--accent-primary' => 'Accent Primary',
            '--accent-secondary' => 'Accent Secondary',
            '--border-color' => 'Border Color',
            '--gradient-start' => 'Gradient Start',
            '--gradient-end' => 'Gradient End',
        ];

        $moduleList = [
            'about' => 'About Cards',
            'projects' => 'Projects',
            'lab' => 'In the Lab',
            'skills' => 'Skills',
            'qa_achievements' => 'QA Achievements',
            'contact' => 'Contact',
        ];
    @endphp

    <div class="mb-5 flex items-center justify-between gap-4">
        <a href="{{ route('admin.themes.index') }}" class="text-sm text-gray-400 hover:text-white transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to All Themes
        </a>
        <div class="flex items-center gap-2">
            <button type="button" id="previewModeBtn" onclick="togglePreviewMode()" class="px-3 py-1.5 rounded-lg bg-gray-800 border border-white/10 text-xs font-medium text-gray-200">
                <i class="fas fa-moon mr-1"></i>Preview: Dark Mode
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.themes.update', $theme) }}" id="themeEditorForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Controls Column -->
            <div class="xl:col-span-7 space-y-6">
                <!-- Basic Info -->
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-indigo-300 mb-4">Theme Info</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Theme Name</label>
                            <input type="text" name="name" value="{{ old('name', $theme->name) }}" required
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Description</label>
                            <input type="text" name="description" value="{{ old('description', $theme->description) }}"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Light Mode Tokens -->
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-amber-300 mb-4"><i class="fas fa-sun mr-2"></i>Light Mode Palette</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($colorFields as $token => $label)
                            @php $val = $light[$token] ?? '#ffffff'; @endphp
                            <div class="flex items-center gap-2 bg-gray-900/60 p-2.5 rounded-xl border border-white/5">
                                <input type="color" value="{{ str_starts_with($val, '#') ? $val : '#6366f1' }}"
                                    oninput="syncColorToText(this)"
                                    class="w-9 h-9 rounded-lg border-0 bg-transparent cursor-pointer shrink-0">
                                <div class="flex-1 min-w-0">
                                    <label class="block text-xs text-gray-400 truncate">{{ $label }}</label>
                                    <input type="text" name="light_tokens[{{ $token }}]" value="{{ $val }}"
                                        data-preview-group="light" data-token="{{ $token }}"
                                        oninput="updateLivePreview()"
                                        class="w-full bg-transparent text-xs font-mono text-white focus:outline-none">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Dark Mode Tokens -->
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-indigo-300 mb-4"><i class="fas fa-moon mr-2"></i>Dark Mode Palette</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($colorFields as $token => $label)
                            @php $val = $dark[$token] ?? '#0f172a'; @endphp
                            <div class="flex items-center gap-2 bg-gray-900/60 p-2.5 rounded-xl border border-white/5">
                                <input type="color" value="{{ str_starts_with($val, '#') ? $val : '#0f172a' }}"
                                    oninput="syncColorToText(this)"
                                    class="w-9 h-9 rounded-lg border-0 bg-transparent cursor-pointer shrink-0">
                                <div class="flex-1 min-w-0">
                                    <label class="block text-xs text-gray-400 truncate">{{ $label }}</label>
                                    <input type="text" name="dark_tokens[{{ $token }}]" value="{{ $val }}"
                                        data-preview-group="dark" data-token="{{ $token }}"
                                        oninput="updateLivePreview()"
                                        class="w-full bg-transparent text-xs font-mono text-white focus:outline-none">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Surfaces & Effects -->
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-cyan-300 mb-4"><i class="fas fa-cube mr-2"></i>Surfaces & Visual Effects</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="flex justify-between text-xs text-gray-400 mb-1">
                                <span>Card Border Radius</span>
                                <span id="val-radius" class="font-mono text-white">{{ $surface['--card-radius'] ?? '20px' }}</span>
                            </label>
                            <input type="range" min="0" max="40" value="{{ intval($surface['--card-radius'] ?? 20) }}"
                                oninput="setPxToken('surface_radius', this.value, 'val-radius')" class="w-full accent-indigo-500">
                            <input type="hidden" id="surface_radius" name="surface_tokens[--card-radius]" value="{{ $surface['--card-radius'] ?? '20px' }}" data-preview-group="surface" data-token="--card-radius">
                        </div>

                        <div>
                            <label class="flex justify-between text-xs text-gray-400 mb-1">
                                <span>Glassmorphism Blur</span>
                                <span id="val-blur" class="font-mono text-white">{{ $surface['--card-blur'] ?? '20px' }}</span>
                            </label>
                            <input type="range" min="0" max="40" value="{{ intval($surface['--card-blur'] ?? 20) }}"
                                oninput="setPxToken('surface_blur', this.value, 'val-blur')" class="w-full accent-indigo-500">
                            <input type="hidden" id="surface_blur" name="surface_tokens[--card-blur]" value="{{ $surface['--card-blur'] ?? '20px' }}" data-preview-group="surface" data-token="--card-blur">
                        </div>

                        <div>
                            <label class="flex justify-between text-xs text-gray-400 mb-1">
                                <span>Card Border Width</span>
                                <span id="val-border" class="font-mono text-white">{{ $surface['--card-border-width'] ?? '1px' }}</span>
                            </label>
                            <input type="range" min="0" max="5" value="{{ intval($surface['--card-border-width'] ?? 1) }}"
                                oninput="setPxToken('surface_border', this.value, 'val-border')" class="w-full accent-indigo-500">
                            <input type="hidden" id="surface_border" name="surface_tokens[--card-border-width]" value="{{ $surface['--card-border-width'] ?? '1px' }}" data-preview-group="surface" data-token="--card-border-width">
                        </div>

                        <div>
                            <label class="flex justify-between text-xs text-gray-400 mb-1">
                                <span>Card Opacity</span>
                                <span id="val-opacity" class="font-mono text-white">{{ $surface['--card-opacity'] ?? '1' }}</span>
                            </label>
                            <input type="range" min="0.4" max="1" step="0.05" value="{{ floatval($surface['--card-opacity'] ?? 1) }}"
                                oninput="document.getElementById('surface_opacity').value = this.value; document.getElementById('val-opacity').textContent = this.value; updateLivePreview();" class="w-full accent-indigo-500">
                            <input type="hidden" id="surface_opacity" name="surface_tokens[--card-opacity]" value="{{ $surface['--card-opacity'] ?? '1' }}" data-preview-group="surface" data-token="--card-opacity">
                        </div>

                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Button Radius</label>
                            <input type="text" name="surface_tokens[--btn-radius]" value="{{ $surface['--btn-radius'] ?? '9999px' }}"
                                data-preview-group="surface" data-token="--btn-radius" oninput="updateLivePreview()"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-xs font-mono text-white">
                        </div>

                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Card Shadow CSS</label>
                            <input type="text" name="surface_tokens[--card-shadow]" value="{{ $surface['--card-shadow'] ?? '0 10px 40px rgba(0, 0, 0, 0.22)' }}"
                                data-preview-group="surface" data-token="--card-shadow" oninput="updateLivePreview()"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-xs font-mono text-white">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs text-gray-400 mb-1">Hover Transform</label>
                            <input type="text" name="surface_tokens[--hover-transform]" value="{{ $surface['--hover-transform'] ?? 'translateY(-6px)' }}"
                                data-preview-group="surface" data-token="--hover-transform" oninput="updateLivePreview()"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-xs font-mono text-white">
                        </div>
                    </div>
                </div>

                <!-- Typography & 32 Font Style Presets -->
                @php $fontPresets = config('fonts.presets', []); @endphp
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-pink-300"><i class="fas fa-font mr-2"></i>Font Style &amp; Typography ({{ count($fontPresets) }} Presets)</h3>
                        <span class="text-xs text-gray-400">Click any font preset below to apply to Headings or Body</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Heading Font</label>
                            <select id="selectFontHeading" name="typography_tokens[--font-heading]" data-preview-group="typography" data-token="--font-heading" onchange="onFontSelectChange(this)"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                                @foreach($fontPresets as $fp)
                                    <option value="{{ $fp['css'] }}" data-google="{{ $fp['google'] }}" {{ str_contains($typo['--font-heading'] ?? '', $fp['name']) ? 'selected' : '' }}>
                                        {{ $fp['name'] }} ({{ $fp['category'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Body Font</label>
                            <select id="selectFontBody" name="typography_tokens[--font-body]" data-preview-group="typography" data-token="--font-body" onchange="onFontSelectChange(this)"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                                @foreach($fontPresets as $fp)
                                    <option value="{{ $fp['css'] }}" data-google="{{ $fp['google'] }}" {{ str_contains($typo['--font-body'] ?? '', $fp['name']) ? 'selected' : '' }}>
                                        {{ $fp['name'] }} ({{ $fp['category'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Font Scale</label>
                            <input type="number" step="0.05" min="0.75" max="1.4" name="typography_tokens[--font-scale]" value="{{ $typo['--font-scale'] ?? '1' }}"
                                data-preview-group="typography" data-token="--font-scale" oninput="updateLivePreview()"
                                class="w-full px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm font-mono text-white">
                        </div>
                    </div>

                    <!-- Visual Font Preset Cards (Hover to Preview, Click to Apply) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 max-h-64 overflow-y-auto pr-1">
                        @foreach($fontPresets as $fp)
                            <div class="p-2.5 rounded-xl bg-gray-900/70 border border-white/10 hover:border-pink-400/60 transition flex flex-col gap-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-white truncate">{{ $fp['name'] }}</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-gray-800 text-gray-400">{{ $fp['category'] }}</span>
                                </div>
                                <div class="flex gap-1.5">
                                    <button type="button"
                                        onmouseenter='hoverFontPreset("heading", @json($fp["css"]), @json($fp["google"]))'
                                        onmouseleave="clearHoverFontPreset()"
                                        onclick='applyFontPreset("heading", @json($fp["css"]), @json($fp["google"]))'
                                        class="flex-1 text-[10px] py-1 rounded-lg bg-pink-500/20 hover:bg-pink-500/35 text-pink-200 font-medium transition">
                                        Heading
                                    </button>
                                    <button type="button"
                                        onmouseenter='hoverFontPreset("body", @json($fp["css"]), @json($fp["google"]))'
                                        onmouseleave="clearHoverFontPreset()"
                                        onclick='applyFontPreset("body", @json($fp["css"]), @json($fp["google"]))'
                                        class="flex-1 text-[10px] py-1 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/35 text-indigo-200 font-medium transition">
                                        Body
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Module Card Styles -->
                <div class="glass-effect rounded-2xl p-5 border border-white/10">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-emerald-300 mb-1"><i class="fas fa-th-large mr-2"></i>Global Module Card Styles</h3>
                    <p class="text-xs text-gray-400 mb-4">Change any module's dropdown to immediately preview its card variant, hover effect, and border style on the right.</p>
                    <div class="space-y-3">
                        @foreach($moduleList as $modKey => $modLabel)
                            @php
                                $ms = $modules[$modKey] ?? ['card_variant' => 'glass', 'hover_effect' => 'lift', 'border_style' => 'solid'];
                            @endphp
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center bg-gray-900/50 p-3 rounded-xl border border-white/5 module-style-row" data-module-key="{{ $modKey }}" data-module-label="{{ $modLabel }}">
                                <button type="button" onclick="selectPreviewModule('{{ $modKey }}')" class="text-left text-sm font-medium text-white hover:text-emerald-300 transition flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-gray-600 module-dot" data-dot="{{ $modKey }}"></span>
                                    {{ $modLabel }}
                                </button>
                                <select name="module_styles[{{ $modKey }}][card_variant]" data-mod-select="{{ $modKey }}" data-mod-prop="card_variant" onchange="onModuleStyleChange('{{ $modKey }}')" class="px-2.5 py-1.5 rounded-lg bg-gray-800 border border-white/10 text-xs text-white">
                                    @foreach(['glass', 'neo', 'minimal', 'glow', 'elevated'] as $v)
                                        <option value="{{ $v }}" {{ ($ms['card_variant'] ?? 'glass') === $v ? 'selected' : '' }}>Variant: {{ ucfirst($v) }}</option>
                                    @endforeach
                                </select>
                                <select name="module_styles[{{ $modKey }}][hover_effect]" data-mod-select="{{ $modKey }}" data-mod-prop="hover_effect" onchange="onModuleStyleChange('{{ $modKey }}')" class="px-2.5 py-1.5 rounded-lg bg-gray-800 border border-white/10 text-xs text-white">
                                    @foreach(['lift', 'glow', 'tilt', 'none'] as $h)
                                        <option value="{{ $h }}" {{ ($ms['hover_effect'] ?? 'lift') === $h ? 'selected' : '' }}>Hover: {{ ucfirst($h) }}</option>
                                    @endforeach
                                </select>
                                <select name="module_styles[{{ $modKey }}][border_style]" data-mod-select="{{ $modKey }}" data-mod-prop="border_style" onchange="onModuleStyleChange('{{ $modKey }}')" class="px-2.5 py-1.5 rounded-lg bg-gray-800 border border-white/10 text-xs text-white">
                                    @foreach(['solid', 'dashed', 'dotted', 'none'] as $b)
                                        <option value="{{ $b }}" {{ ($ms['border_style'] ?? 'solid') === $b ? 'selected' : '' }}>Border: {{ ucfirst($b) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Save Actions -->
                <div class="flex flex-wrap items-center gap-3 pb-6">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-pink-500 hover:from-indigo-600 hover:to-pink-600 text-white font-semibold shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    @if(! $theme->is_active)
                        <button type="submit" name="activate_now" value="1" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-lg transition">
                            <i class="fas fa-bolt mr-2"></i>Save & Activate Live
                        </button>
                    @endif
                </div>
            </div>

            <!-- Live Preview Column (Sticky) -->
            <div class="xl:col-span-5 xl:sticky xl:top-6">
                <div class="rounded-2xl overflow-hidden border border-white/15 shadow-2xl">
                    <div class="bg-gray-800 px-4 py-2.5 flex items-center justify-between border-b border-white/10">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                        </div>
                        <span class="text-xs text-gray-300 font-mono" id="previewModuleTag">live-preview • projects</span>
                    </div>

                    <div id="livePreviewCanvas" class="p-6 transition-all duration-300" style="min-height: 440px;">
                        <p class="text-xs uppercase tracking-widest mb-2" id="previewSubtitle" style="opacity: 0.75;">Portfolio Preview</p>
                        <h2 id="previewHeading" class="text-3xl font-extrabold mb-3">Sandipan Bhunia</h2>
                        <p id="previewBody" class="text-sm mb-5" style="opacity: 0.85;">
                            Real-time preview updates as you drag sliders or pick colors — zero page reload needed.
                        </p>

                        <div id="previewCard" class="p-5 mb-5 transition-all duration-300 cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-bold text-base" id="previewCardTitle">Featured Project</span>
                                <span id="previewBadge" class="px-2.5 py-0.5 text-xs font-semibold rounded-full">Laravel 11</span>
                            </div>
                            <p id="previewCardText" class="text-sm mb-4">Dynamic theme engine powered by PostgreSQL JSON tokens and Blade components.</p>
                            <div class="flex gap-2">
                                <span id="previewBtnPrimary" class="px-4 py-2 text-xs font-semibold cursor-default">View Work</span>
                                <span id="previewBtnOutline" class="px-4 py-2 text-xs font-semibold cursor-default">Contact</span>
                            </div>
                        </div>
                        <p class="text-[11px] font-mono opacity-60" id="previewStyleHint">Hover over the card above to test the selected hover animation.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            let previewMode = 'dark';
            let activePreviewModule = 'projects';
            let currentHoverEffect = 'lift';
            let currentHoverTransform = 'translateY(-6px)';
            let currentBaseShadow = '';
            let currentBorderColor = '';
            let currentAccent = '';

            function togglePreviewMode() {
                previewMode = previewMode === 'dark' ? 'light' : 'dark';
                const btn = document.getElementById('previewModeBtn');
                btn.innerHTML = previewMode === 'dark'
                    ? '<i class="fas fa-moon mr-1"></i>Preview: Dark Mode'
                    : '<i class="fas fa-sun mr-1"></i>Preview: Light Mode';
                updateLivePreview();
            }

            function selectPreviewModule(modKey) {
                activePreviewModule = modKey;
                updateLivePreview();
            }

            const loadedFonts = new Set();

            function loadGoogleFont(googleFamily) {
                if (!googleFamily || loadedFonts.has(googleFamily)) return;
                loadedFonts.add(googleFamily);
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = `https://fonts.googleapis.com/css2?family=${googleFamily}&display=swap`;
                document.head.appendChild(link);
            }

            function onFontSelectChange(selectEl) {
                const opt = selectEl.options[selectEl.selectedIndex];
                if (opt && opt.dataset.google) loadGoogleFont(opt.dataset.google);
                updateLivePreview();
            }

            let tempHeadingFont = null;
            let tempBodyFont = null;

            function hoverFontPreset(target, cssValue, googleFamily) {
                loadGoogleFont(googleFamily);
                if (target === 'heading') {
                    tempHeadingFont = cssValue;
                } else {
                    tempBodyFont = cssValue;
                }
                updateLivePreview();
            }

            function clearHoverFontPreset() {
                tempHeadingFont = null;
                tempBodyFont = null;
                updateLivePreview();
            }

            function applyFontPreset(target, cssValue, googleFamily) {
                loadGoogleFont(googleFamily);
                tempHeadingFont = null;
                tempBodyFont = null;
                const sel = document.getElementById(target === 'heading' ? 'selectFontHeading' : 'selectFontBody');
                if (sel) {
                    sel.value = cssValue;
                }
                updateLivePreview();
            }

            function getContrastText(hex) {
                if (!hex || !hex.startsWith('#')) return '#ffffff';
                const c = hex.replace('#', '');
                if (c.length !== 6 && c.length !== 3) return '#ffffff';
                const full = c.length === 3 ? c.split('').map(x => x + x).join('') : c;
                const r = parseInt(full.slice(0, 2), 16);
                const g = parseInt(full.slice(2, 4), 16);
                const b = parseInt(full.slice(4, 6), 16);
                const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
                return luminance > 0.68 ? '#0d0d0f' : '#ffffff';
            }

            function onModuleStyleChange(modKey) {
                activePreviewModule = modKey;
                updateLivePreview();
            }

            function syncColorToText(colorInput) {
                const textInput = colorInput.parentElement.querySelector('input[type="text"]');
                if (textInput) {
                    textInput.value = colorInput.value;
                    updateLivePreview();
                }
            }

            function setPxToken(hiddenId, val, labelId) {
                document.getElementById(hiddenId).value = val + 'px';
                document.getElementById(labelId).textContent = val + 'px';
                updateLivePreview();
            }

            function getToken(group, token) {
                const el = document.querySelector(`[data-preview-group="${group}"][data-token="${token}"]`);
                return el ? el.value : '';
            }

            function getModuleProp(modKey, prop, fallback) {
                const el = document.querySelector(`[data-mod-select="${modKey}"][data-mod-prop="${prop}"]`);
                return el ? el.value : fallback;
            }

            function updateLivePreview() {
                const canvas = document.getElementById('livePreviewCanvas');
                const card = document.getElementById('previewCard');
                const heading = document.getElementById('previewHeading');
                const bodyText = document.getElementById('previewBody');
                const cardTitle = document.getElementById('previewCardTitle');
                const cardText = document.getElementById('previewCardText');
                const badge = document.getElementById('previewBadge');
                const btnPrimary = document.getElementById('previewBtnPrimary');
                const btnOutline = document.getElementById('previewBtnOutline');

                const bg1 = getToken(previewMode, '--gradient-start') || '#0f172a';
                const bg2 = getToken(previewMode, '--bg-secondary') || '#1e1b4b';
                const bg3 = getToken(previewMode, '--gradient-end') || '#312e81';
                const surface = getToken(previewMode, '--surface-card') || 'rgba(255,255,255,0.08)';
                const textPrimary = getToken(previewMode, '--text-primary') || '#ffffff';
                const textSecondary = getToken(previewMode, '--text-secondary') || '#cbd5e1';
                const accent1 = getToken(previewMode, '--accent-primary') || '#6366f1';
                const accent2 = getToken(previewMode, '--accent-secondary') || '#ec4899';
                const border = getToken(previewMode, '--border-color') || 'rgba(255,255,255,0.2)';

                const radius = getToken('surface', '--card-radius') || '20px';
                const blur = getToken('surface', '--card-blur') || '20px';
                const borderW = getToken('surface', '--card-border-width') || '1px';
                const opacity = getToken('surface', '--card-opacity') || '1';
                const shadow = getToken('surface', '--card-shadow') || '0 10px 40px rgba(0,0,0,0.22)';
                const btnRadius = getToken('surface', '--btn-radius') || '9999px';
                const hoverTransform = getToken('surface', '--hover-transform') || 'translateY(-6px)';
                const fontHeading = tempHeadingFont || getToken('typography', '--font-heading') || 'Inter, sans-serif';
                const fontBody = tempBodyFont || getToken('typography', '--font-body') || 'Inter, sans-serif';
                const fontScale = parseFloat(getToken('typography', '--font-scale')) || 1;

                // Module style overrides
                const cardVariant = getModuleProp(activePreviewModule, 'card_variant', 'glass');
                const hoverEffect = getModuleProp(activePreviewModule, 'hover_effect', 'lift');
                const borderStyle = getModuleProp(activePreviewModule, 'border_style', 'solid');

                currentHoverEffect = hoverEffect;
                currentHoverTransform = hoverTransform;
                currentBorderColor = border;
                currentAccent = accent1;

                // Highlight active module indicator dot & preview header label
                document.querySelectorAll('.module-dot').forEach(dot => {
                    dot.style.background = dot.dataset.dot === activePreviewModule ? '#10b981' : '#4b5563';
                });
                const modRow = document.querySelector(`.module-style-row[data-module-key="${activePreviewModule}"]`);
                const modLabel = modRow ? modRow.dataset.moduleLabel : activePreviewModule;
                document.getElementById('previewModuleTag').textContent = `live-preview • ${modLabel} (${cardVariant})`;
                cardTitle.textContent = `${modLabel} Sample`;
                document.getElementById('previewStyleHint').textContent = `variant: ${cardVariant} • hover: ${hoverEffect} • border: ${borderStyle} • scale: ${fontScale}x`;

                // Canvas & Typography
                canvas.style.background = `linear-gradient(135deg, ${bg1} 0%, ${bg2} 55%, ${bg3} 100%)`;
                canvas.style.color = textPrimary;
                canvas.style.fontFamily = fontBody;
                heading.style.fontFamily = fontHeading;
                heading.style.fontSize = `${(1.875 * fontScale).toFixed(3)}rem`;
                heading.style.color = textPrimary;
                bodyText.style.fontSize = `${(0.875 * fontScale).toFixed(3)}rem`;
                bodyText.style.color = textSecondary;
                cardText.style.color = textSecondary;
                cardText.style.fontSize = `${(0.875 * fontScale).toFixed(3)}rem`;
                cardTitle.style.color = textPrimary;
                cardTitle.style.fontFamily = fontHeading;

                // Apply card variant + border style
                card.style.borderRadius = radius;
                card.style.opacity = opacity;
                card.style.background = surface;
                card.style.backdropFilter = (cardVariant === 'glass' || cardVariant === 'glow') ? `blur(${blur})` : 'none';
                card.style.webkitBackdropFilter = card.style.backdropFilter;

                if (cardVariant === 'neo') {
                    card.style.border = borderStyle === 'none' ? '0' : `3px ${borderStyle} ${accent1}`;
                    currentBaseShadow = `6px 6px 0 ${accent1}`;
                } else if (cardVariant === 'minimal') {
                    card.style.border = borderStyle === 'none' ? '0' : `1px ${borderStyle} ${border}`;
                    currentBaseShadow = 'none';
                } else if (cardVariant === 'glow') {
                    card.style.border = borderStyle === 'none' ? '0' : `${borderW} ${borderStyle} ${accent1}`;
                    currentBaseShadow = `0 0 24px ${accent1}40`;
                } else if (cardVariant === 'elevated') {
                    card.style.border = borderStyle === 'none' ? '0' : `1px ${borderStyle} ${border}`;
                    currentBaseShadow = '0 20px 50px rgba(0, 0, 0, 0.35)';
                } else {
                    card.style.border = borderStyle === 'none' ? '0' : `${borderW} ${borderStyle} ${border}`;
                    currentBaseShadow = shadow;
                }
                card.style.boxShadow = currentBaseShadow;

                // Badges & buttons with automatic readable text contrast
                const accentTextColor = getContrastText(accent1);
                badge.style.background = accent1;
                badge.style.color = accentTextColor;

                btnPrimary.style.background = `linear-gradient(135deg, ${accent1}, ${accent2})`;
                btnPrimary.style.color = accentTextColor;
                btnPrimary.style.borderRadius = btnRadius;

                btnOutline.style.border = `1.5px solid ${border}`;
                btnOutline.style.color = textPrimary;
                btnOutline.style.borderRadius = btnRadius;
            }

            document.addEventListener('DOMContentLoaded', () => {
                const card = document.getElementById('previewCard');
                card.addEventListener('mouseenter', () => {
                    if (currentHoverEffect === 'lift') {
                        card.style.transform = currentHoverTransform;
                        card.style.boxShadow = '0 20px 50px rgba(0, 0, 0, 0.35)';
                    } else if (currentHoverEffect === 'glow') {
                        card.style.transform = 'translateY(-4px)';
                        card.style.boxShadow = `0 0 36px ${currentAccent}80`;
                    } else if (currentHoverEffect === 'tilt') {
                        card.style.transform = 'perspective(900px) rotateX(4deg) rotateY(-4deg) translateY(-5px)';
                    } else {
                        card.style.transform = 'none';
                    }
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'none';
                    card.style.boxShadow = currentBaseShadow;
                });

                updateLivePreview();
            });
        </script>
    @endpush
@endsection
