<?php

namespace App\Models;

use App\Services\ThemeService;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'is_active',
        'sort_order',
        'layout_variant',
        'style_overrides',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'style_overrides' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => ThemeService::flushSectionsCache());
        static::deleted(fn () => ThemeService::flushSectionsCache());
    }

    /**
     * Return inline CSS styles built from style_overrides JSON.
     */
    public function getInlineStylesAttribute(): string
    {
        $overrides = $this->style_overrides ?? [];
        $styles = [];

        if (! empty($overrides['background'])) {
            $styles[] = 'background: ' . e($overrides['background']);
        }
        if (! empty($overrides['padding_y'])) {
            $styles[] = 'padding-top: ' . e($overrides['padding_y']) . '; padding-bottom: ' . e($overrides['padding_y']);
        }
        if (! empty($overrides['text_color'])) {
            $styles[] = 'color: ' . e($overrides['text_color']);
        }

        return implode('; ', $styles);
    }

    /**
     * Return optional max-width container style.
     */
    public function getContainerStyleAttribute(): string
    {
        $maxWidth = $this->style_overrides['max_width'] ?? null;
        return $maxWidth ? 'max-width: ' . e($maxWidth) . ';' : '';
    }
}
