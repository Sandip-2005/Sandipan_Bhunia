@extends('admin.layout')

@section('title', 'UI Builder - Themes')
@section('page-title', 'UI & Theme Builder')
@section('page-description', 'Customize colors, typography, card styles, and effects across your entire portfolio')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.themes.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-medium text-sm">
                <i class="fas fa-palette mr-2"></i>Themes &amp; Styles
            </a>
        </div>

        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('admin.themes.reset') }}" onsubmit="return confirm('Reset and activate the default Obsidian Glass theme preset?');">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/30 text-sm font-medium transition">
                    <i class="fas fa-undo mr-2"></i>Reset to Default
                </button>
            </form>
        </div>
    </div>

    <!-- Create New Theme -->
    <div class="glass-effect rounded-2xl p-5 mb-8 border border-white/10">
        <h3 class="text-base font-semibold text-white mb-3"><i class="fas fa-plus-circle text-indigo-400 mr-2"></i>Create Custom Theme Preset</h3>
        <form method="POST" action="{{ route('admin.themes.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <input type="text" name="name" placeholder="Theme name (e.g. Midnight Aurora)" required
                class="px-4 py-2.5 rounded-xl bg-gray-900/70 border border-white/10 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">
            <input type="text" name="description" placeholder="Short description (optional)"
                class="px-4 py-2.5 rounded-xl bg-gray-900/70 border border-white/10 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-pink-500 hover:from-indigo-600 hover:to-pink-600 text-white font-semibold transition">
                <i class="fas fa-magic mr-2"></i>Create & Customize
            </button>
        </form>
    </div>

    <!-- Theme Presets Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($themes as $theme)
            @php
                $light = $theme->light_tokens ?? [];
                $dark = $theme->dark_tokens ?? [];
                $gradStart = $light['--gradient-start'] ?? '#667eea';
                $gradEnd = $light['--gradient-end'] ?? '#f5576c';
                $accent1 = $dark['--accent-primary'] ?? ($light['--accent-primary'] ?? '#6366f1');
                $accent2 = $dark['--accent-secondary'] ?? ($light['--accent-secondary'] ?? '#ec4899');
            @endphp
            <div class="rounded-2xl overflow-hidden border {{ $theme->is_active ? 'border-indigo-400 ring-2 ring-indigo-500/40' : 'border-white/10' }} bg-gray-800/80 flex flex-col">
                <!-- Swatch Preview Header -->
                <div class="h-28 p-4 flex flex-col justify-between relative"
                     style="background: linear-gradient(135deg, {{ $gradStart }}, {{ $gradEnd }});">
                    <div class="flex items-center justify-between">
                        @if($theme->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500 text-white shadow">
                                <i class="fas fa-check-circle mr-1"></i>ACTIVE
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-black/40 text-white/80">
                                Preset
                            </span>
                        @endif
                        @if($theme->is_default)
                            <span class="px-2.5 py-1 rounded-full text-xs bg-black/40 text-amber-300">Default</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full border border-white/40 shadow" style="background: {{ $accent1 }};" title="Primary Accent"></span>
                        <span class="w-5 h-5 rounded-full border border-white/40 shadow" style="background: {{ $accent2 }};" title="Secondary Accent"></span>
                        <span class="w-5 h-5 rounded-full border border-white/40 shadow" style="background: {{ $dark['--bg-primary'] ?? '#0f172a' }};" title="Dark Background"></span>
                        <span class="w-5 h-5 rounded-full border border-white/40 shadow" style="background: {{ $light['--bg-primary'] ?? '#667eea' }};" title="Light Background"></span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col">
                    <h4 class="text-lg font-bold text-white">{{ $theme->name }}</h4>
                    <p class="text-sm text-gray-400 mt-1 mb-4 flex-1">{{ $theme->description ?: 'Custom database-driven theme preset.' }}</p>

                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-white/10">
                        <a href="{{ route('admin.themes.edit', $theme) }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 text-sm font-medium transition">
                            <i class="fas fa-sliders-h mr-1"></i>Customize
                        </a>

                        @if(! $theme->is_active)
                            <form method="POST" action="{{ route('admin.themes.activate', $theme) }}">
                                @csrf
                                <button type="submit" class="px-3 py-2 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 text-sm font-medium transition">
                                    <i class="fas fa-bolt mr-1"></i>Activate
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('admin.themes.duplicate', $theme) }}">
                            @csrf
                            <button type="submit" title="Duplicate" class="px-3 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-200 text-sm transition">
                                <i class="fas fa-copy"></i>
                            </button>
                        </form>

                        @if(! $theme->is_active && ! $theme->is_default)
                            <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" onsubmit="return confirm('Delete this theme preset?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete" class="px-3 py-2 rounded-lg bg-red-500/20 hover:bg-red-500/30 text-red-300 text-sm transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
