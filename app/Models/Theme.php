<?php

namespace App\Models;

use App\Services\ThemeService;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'is_default',
        'light_tokens',
        'dark_tokens',
        'surface_tokens',
        'typography_tokens',
        'module_styles',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'light_tokens' => 'array',
        'dark_tokens' => 'array',
        'surface_tokens' => 'array',
        'typography_tokens' => 'array',
        'module_styles' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => ThemeService::flushCache());
        static::deleted(fn () => ThemeService::flushCache());
    }

    /**
     * Activate this theme and deactivate all others atomically.
     */
    public function activate(): void
    {
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
        ThemeService::flushCache();
    }

    /**
     * Get the resolved style configuration for a module (projects, lab, skills, qa_achievements, about, contact).
     */
    public function getModuleStyle(string $module): array
    {
        $defaults = [
            'card_variant' => 'glass',
            'hover_effect' => 'lift',
            'border_style' => 'solid',
        ];

        return array_merge($defaults, $this->module_styles[$module] ?? []);
    }
}
