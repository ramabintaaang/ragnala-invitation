<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrideGroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'gender',
        'call_name',
        'full_name',
        'order_text',
        'father_name',
        'mother_name',
        'instagram',
        'photo_url',
        'order_index',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getNameAttribute()
    {
        return $this->full_name;
    }

    public function getNicknameAttribute()
    {
        return $this->call_name;
    }
}
