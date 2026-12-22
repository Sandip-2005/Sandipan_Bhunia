<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('sort_order')->orderByDesc('id')->get();
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.form', ['education' => new Education(['is_active' => true, 'score_label' => 'Avg SGPA'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validateAndNormalize($request);
        Education::create($data);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education card added successfully!');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.form', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $data = $this->validateAndNormalize($request);
        $education->update($data);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education card updated successfully!');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education card deleted.');
    }

    private function validateAndNormalize(Request $request): array
    {
        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'period' => 'nullable|string|max:100',
            'status_badge' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'score_label' => 'nullable|string|max:60',
            'score_value' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'semesters' => 'nullable|array',
            'semesters.*.label' => 'nullable|string|max:80',
            'semesters.*.sgpa' => 'nullable|numeric|min:0|max:10',
        ]);

        $semesters = collect($request->input('semesters', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['label'] ?? ''))) && isset($row['sgpa']) && $row['sgpa'] !== '')
            ->map(fn ($row) => [
                'label' => trim((string) $row['label']),
                'sgpa' => (float) $row['sgpa'],
            ])
            ->values()
            ->all();

        $validated['semesters'] = $semesters;
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
