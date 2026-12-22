@extends('admin.layout')

@php $isEdit = $education->exists; @endphp

@section('title', $isEdit ? 'Edit Education' : 'Add Education')
@section('page-title', $isEdit ? 'Edit Education Card' : 'Add Education Card')
@section('page-description', 'Add current degrees, further education (e.g. MCA / M.Tech), or certifications with optional semester SGPA scores')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.educations.index') }}" class="text-sm text-gray-400 hover:text-white transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Education List
        </a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.educations.update', $education) : route('admin.educations.store') }}" class="max-w-4xl space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="glass-effect rounded-2xl p-6 border border-white/10 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Degree / Program *</label>
                    <input type="text" name="degree" value="{{ old('degree', $education->degree) }}" required
                        placeholder="e.g. Master of Computer Applications (MCA)"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Institution / University *</label>
                    <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" required
                        placeholder="e.g. Contai College (MAKAUT)"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Location</label>
                    <input type="text" name="location" value="{{ old('location', $education->location) }}"
                        placeholder="e.g. Purba Medinipur"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Time Period</label>
                    <input type="text" name="period" value="{{ old('period', $education->period) }}"
                        placeholder="e.g. 2023 – 2026"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Status Badge</label>
                    <input type="text" name="status_badge" value="{{ old('status_badge', $education->status_badge) }}"
                        placeholder="e.g. 4 Semesters Completed / Pursuing"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Score Label</label>
                        <input type="text" name="score_label" value="{{ old('score_label', $education->score_label ?: 'Avg SGPA') }}"
                            placeholder="Avg SGPA"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Score Override</label>
                        <input type="text" name="score_value" value="{{ old('score_value', $education->score_value) }}"
                            placeholder="Auto from semesters"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1">Summary / Highlights</label>
                <textarea name="summary" rows="3" placeholder="Brief summary of coursework, honors, or focus areas..."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-gray-900 border border-white/10 text-white focus:border-indigo-500 focus:outline-none">{{ old('summary', $education->summary) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-2">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $education->sort_order ?? 1) }}"
                        class="w-28 px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-white">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer mt-4">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $education->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 accent-emerald-500">
                    <span class="text-sm text-gray-200">Show on About page</span>
                </label>
            </div>
        </div>

        <!-- Dynamic Semester SGPA Rows -->
        <div class="glass-effect rounded-2xl p-6 border border-white/10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-indigo-300">Semester SGPA Breakdown (Optional)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Leave empty if this education card doesn't need a semester breakdown chart.</p>
                </div>
                <button type="button" onclick="addSemesterRow()" class="px-3 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 text-xs font-semibold">
                    <i class="fas fa-plus mr-1"></i>Add Semester
                </button>
            </div>

            @php
                $rows = old('semesters', $education->semesters ?? []);
            @endphp
            <div id="semesterRows" class="space-y-3">
                @foreach($rows as $i => $row)
                    <div class="flex items-center gap-3 semester-row">
                        <input type="text" name="semesters[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Semester {{ $i + 1 }}"
                            class="flex-1 px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                        <input type="number" step="0.01" min="0" max="10" name="semesters[{{ $i }}][sgpa]" value="{{ $row['sgpa'] ?? '' }}" placeholder="SGPA (0–10)"
                            class="w-36 px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                        <button type="button" onclick="this.closest('.semester-row').remove()" class="px-3 py-2 rounded-xl bg-red-500/20 hover:bg-red-500/30 text-red-300 text-xs">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-pink-500 hover:from-indigo-600 hover:to-pink-600 text-white font-semibold shadow-lg transition">
                <i class="fas fa-save mr-2"></i>{{ $isEdit ? 'Update Education Card' : 'Save Education Card' }}
            </button>
            <a href="{{ route('admin.educations.index') }}" class="px-5 py-3 rounded-xl bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium">Cancel</a>
        </div>
    </form>

    @push('scripts')
        <script>
            let semIdx = {{ count($rows) }};
            function addSemesterRow() {
                const container = document.getElementById('semesterRows');
                const div = document.createElement('div');
                div.className = 'flex items-center gap-3 semester-row';
                div.innerHTML = `
                    <input type="text" name="semesters[${semIdx}][label]" placeholder="Semester ${semIdx + 1}"
                        class="flex-1 px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                    <input type="number" step="0.01" min="0" max="10" name="semesters[${semIdx}][sgpa]" placeholder="SGPA (0–10)"
                        class="w-36 px-3 py-2 rounded-xl bg-gray-900 border border-white/10 text-sm text-white">
                    <button type="button" onclick="this.closest('.semester-row').remove()" class="px-3 py-2 rounded-xl bg-red-500/20 hover:bg-red-500/30 text-red-300 text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                container.appendChild(div);
                semIdx++;
            }
        </script>
    @endpush
@endsection
