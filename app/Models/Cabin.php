<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabin extends Model
{
    protected $fillable = [
        'floor_id',
        'cabin_number',
        'capacity_seats',
        'is_furnished',
        'has_meeting_room',
        'has_parking',
        'monthly_rent',
        'status'
    ];

    protected $casts = [
        'is_furnished' => 'boolean',
        'has_meeting_room' => 'boolean',
        'has_parking' => 'boolean',
        'monthly_rent' => 'decimal:2'
    ];

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
