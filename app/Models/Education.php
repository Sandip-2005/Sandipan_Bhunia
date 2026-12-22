<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'degree',
        'institution',
        'location',
        'period',
        'status_badge',
        'summary',
        'score_label',
        'score_value',
        'semesters',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'semesters' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getComputedAvgSgpaAttribute(): ?float
    {
        $items = collect($this->semesters ?? [])
            ->filter(fn ($s) => isset($s['sgpa']) && is_numeric($s['sgpa']));

        if ($items->isEmpty()) {
            return null;
        }

        return round($items->avg(fn ($s) => (float) $s['sgpa']), 2);
    }

    public function getDisplayScoreAttribute(): ?string
    {
        if (! empty($this->score_value)) {
            return $this->score_value;
        }
        $avg = $this->computed_avg_sgpa;
        return $avg !== null ? number_format($avg, 2) . ' / 10' : null;
    }
}
