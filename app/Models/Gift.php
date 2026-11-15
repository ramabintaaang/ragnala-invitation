<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gift extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'gift_type',
        'provider_name',
        'account_number',
        'account_holder',
        'physical_address',
        'receiver_name',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getBankNameAttribute()
    {
        return $this->provider_name;
    }

    public function getAccountNameAttribute()
    {
        return $this->account_holder ?? $this->receiver_name;
    }

    public function getAddressAttribute()
    {
        return $this->physical_address;
    }

    public function getTypeAttribute()
    {
        return $this->gift_type;
    }
}
