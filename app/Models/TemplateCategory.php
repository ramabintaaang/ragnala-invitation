<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'parent_id'  => 'integer',
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(TemplateCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(TemplateCategory::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function templates(): HasMany
    {
        return $this->hasMany(Template::class, 'category_id');
    }

    /**
     * Label bertingkat untuk kebutuhan dropdown/badge admin (mis. "Wedding › Adat & Budaya Nusantara").
     */
    public function getDisplayLabelAttribute(): string
    {
        return $this->parent
            ? "{$this->parent->name} › {$this->name}"
            : $this->name;
    }
}
