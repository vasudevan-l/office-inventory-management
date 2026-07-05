<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Requirement extends Model
{
    protected $fillable = [
        'client_name',
        'client_email',
        'seats_needed',
        'budget',
        'preferred_building_id',
        'preferred_city',
        'needs_meeting_room',
        'needs_parking',
        'needs_furnished',
        'access_token',
        'expires_at'
    ];

    protected $casts = [
        'needs_meeting_room' => 'boolean',
        'needs_parking' => 'boolean',
        'needs_furnished' => 'boolean',
        'budget' => 'decimal:2',
        'expires_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($requirement) {
            if (empty($requirement->access_token)) {
                $requirement->access_token = Str::random(40);
            }
            if (empty($requirement->expires_at)) {
                $requirement->expires_at = now()->addDays(14);
            }
        });
    }

    public function preferredBuilding(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'preferred_building_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
