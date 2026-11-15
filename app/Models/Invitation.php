<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',
        'event_type',
        'status',
        'price_paid',
        'purchased_at',
        'expires_at',
        'cover_photo',
        'music_url',
        'quote_title',
        'quote_content',
        'quote_source',
        'primary_lang',
        'is_multilingual',
        'custom_config',
    ];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'purchased_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_multilingual' => 'boolean',
            'custom_config' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function brideGrooms(): HasMany
    {
        return $this->hasMany(BrideGroom::class)->orderBy('order_index');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('sort_order');
    }

    public function loveStories(): HasMany
    {
        return $this->hasMany(LoveStory::class)->orderBy('sort_order');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('sort_order');
    }

    public function gifts(): HasMany
    {
        return $this->hasMany(Gift::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class)->orderByDesc('is_pinned')->latest();
    }

    /**
     * Check if invitation has expired based on expires_at timestamp.
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && Carbon::now()->greaterThanOrEqualTo($this->expires_at);
    }

    /**
     * Check if invitation is active and accessible by the public.
     */
    public function isPubliclyAccessible(): bool
    {
        return $this->status === 'published' && ! $this->isExpired();
    }

    /**
     * Get remaining days of validity.
     */
    public function remainingDays(): int
    {
        if ($this->isExpired() || ! $this->expires_at) {
            return 0;
        }

        return (int) Carbon::now()->diffInDays($this->expires_at, false);
    }

    /**
     * Check if a specific content section is visible based on custom_config.
     * Default is true (visible) unless explicitly set to false.
     */
    public function isSectionVisible(string $section): bool
    {
        $sections = $this->custom_config['sections'] ?? [];

        if (array_key_exists($section, $sections)) {
            return (bool) $sections[$section];
        }

        return true;
    }

    /**
     * Get the cover photo URL or fall back to the template's prewedding cover image.
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_photo) {
            if (str_starts_with($this->cover_photo, 'http://') || str_starts_with($this->cover_photo, 'https://') || str_starts_with($this->cover_photo, '/')) {
                return $this->cover_photo;
            }

            return \Illuminate\Support\Facades\Storage::url($this->cover_photo);
        }

        $templateSlug = $this->template?->slug ?? 'asmaraloka';

        if (file_exists(public_path("templates/{$templateSlug}/prewedding-desktop.jpg"))) {
            return asset("templates/{$templateSlug}/prewedding-desktop.jpg");
        }

        if (file_exists(public_path("templates/{$templateSlug}/thumbnail-motion.webp"))) {
            return asset("templates/{$templateSlug}/thumbnail-motion.webp");
        }

        if ($this->template?->thumbnail_url) {
            return asset($this->template->thumbnail_url);
        }

        return asset('templates/asmaraloka/prewedding-desktop.jpg');
    }

    /**
     * Alias for cover_url to represent the invitation thumbnail.
     */
    public function getThumbnailUrlAttribute(): string
    {
        return $this->cover_url;
    }
}
