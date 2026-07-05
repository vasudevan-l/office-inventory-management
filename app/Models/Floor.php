<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Floor extends Model
{
    protected $fillable = ['building_id', 'floor_number', 'floor_name', 'status'];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function cabins(): HasMany
    {
        return $this->hasMany(Cabin::class);
    }

    public function recalculateStatus(): void
    {
        $cabins = $this->cabins()->get();

        if ($cabins->isEmpty()) {
            $this->status = 'Available';
            $this->saveQuietly();
            return;
        }

        $statuses = $cabins->pluck('status')->all();
        $status = $this->deriveStatus($statuses);

        $this->status = $status;
        $this->saveQuietly();
    }

    protected function deriveStatus(array $statuses): string
    {
        if (empty($statuses)) {
            return 'Available';
        }

        $allOccupiedOrBooked = collect($statuses)->every(fn ($value) => in_array($value, ['Occupied', 'Booked'], true));
        if ($allOccupiedOrBooked) {
            return 'Full';
        }

        $allMaintenance = collect($statuses)->every(fn ($value) => $value === 'Maintenance');
        if ($allMaintenance) {
            return 'Under Maintenance';
        }

        $hasAvailable = collect($statuses)->contains('Available');
        if ($hasAvailable) {
            return 'Available';
        }

        return 'Partially Available';
    }
}
