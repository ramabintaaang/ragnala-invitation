<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'media_type',
        'media_url',
        'caption',
        'sort_order',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /**
     * Get the standardized photo URL for templates and components.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->media_url) {
            return null;
        }

        if (str_starts_with($this->media_url, 'http://') || str_starts_with($this->media_url, 'https://') || str_starts_with($this->media_url, '/')) {
            return $this->media_url;
        }

        return \Illuminate\Support\Facades\Storage::url($this->media_url);
    }

    /**
     * Alias attribute for photo_url.
     */
    public function getUrlAttribute(): ?string
    {
        return $this->photo_url;
    }
}
