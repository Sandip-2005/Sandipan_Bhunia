@extends('admin.layout')

@section('title', 'Education')
@section('page-title', 'Education & Academic Records')
@section('page-description', 'Manage degrees, further education cards, and semester SGPA breakdowns displayed on the About page')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-gray-400">Each card renders on <code class="text-indigo-300">/about</code> with an optional Semester SGPA breakdown panel.</p>
        <a href="{{ route('admin.educations.create') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-pink-500 hover:from-indigo-600 hover:to-pink-600 text-white text-sm font-semibold shadow-lg transition">
            <i class="fas fa-plus mr-2"></i>Add Education Card
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($educations as $edu)
            <div class="glass-effect rounded-2xl p-6 border border-white/10 flex flex-col">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $edu->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-gray-700 text-gray-400' }}">
                                {{ $edu->is_active ? 'Visible' : 'Hidden' }}
                            </span>
                            @if($edu->period)
                                <span class="text-xs text-gray-400">{{ $edu->period }}</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-white">{{ $edu->degree }}</h3>
                        <p class="text-sm text-indigo-300">{{ $edu->institution }}@if($edu->location), {{ $edu->location }}@endif</p>
                    </div>
                    <span class="text-xs font-mono text-gray-500">#{{ $edu->sort_order }}</span>
                </div>

                @if($edu->summary)
                    <p class="text-sm text-gray-400 mb-4">{{ $edu->summary }}</p>
                @endif

                <div class="flex flex-wrap gap-2 mb-4">
                    @if($edu->display_score)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300">
                            {{ $edu->score_label ?: 'Avg SGPA' }}: {{ $edu->display_score }}
                        </span>
                    @endif
                    @if($edu->status_badge)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300">
                            {{ $edu->status_badge }}
                        </span>
                    @endif
                    @if(!empty($edu->semesters))
                        <span class="px-2.5 py-1 rounded-full text-xs bg-gray-800 text-gray-300">
                            {{ count($edu->semesters) }} semester(s)
                        </span>
                    @endif
                </div>

                <div class="mt-auto pt-3 border-t border-white/10 flex items-center gap-2">
                    <a href="{{ route('admin.educations.edit', $edu) }}" class="px-4 py-2 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 text-sm font-medium transition">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <form method="POST" action="{{ route('admin.educations.destroy', $edu) }}" onsubmit="return confirm('Delete this education card?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-500/20 hover:bg-red-500/30 text-red-300 text-sm font-medium transition">
                            <i class="fas fa-trash mr-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 glass-effect rounded-2xl p-10 text-center border border-white/10">
                <p class="text-gray-400 mb-4">No education records yet. Add your first degree or certification.</p>
                <a href="{{ route('admin.educations.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold">
                    <i class="fas fa-plus mr-2"></i>Add Education Card
                </a>
            </div>
        @endforelse
    </div>
@endsection
