<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'active_days',
        'thumbnail_url',
        'description',
        'version',
        'is_active',
        'is_premium',
        'supported_modules',
        'default_config',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'active_days' => 'integer',
            'is_active' => 'boolean',
            'is_premium' => 'boolean',
            'supported_modules' => 'array',
            'default_config' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TemplateCategory::class, 'category_id');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }
}
