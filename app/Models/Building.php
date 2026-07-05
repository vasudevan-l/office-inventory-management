<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    protected $fillable = [
        'name',
        'door_number',
        'street_name',
        'city',
        'state',
        'pincode',
        'images',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function floors(): HasMany
    {
        return $this->hasMany(Floor::class);
    }

    public function recalculateStatus(): void
    {
        $floors = $this->floors()->with('cabins')->get();

        if ($floors->isEmpty()) {
            $this->status = 'Available';
            $this->saveQuietly();
            return;
        }

        $statuses = $floors->pluck('status')->filter()->all();
        $status = $this->deriveStatus($statuses);

        $this->status = $status;
        $this->saveQuietly();
    }

    protected function deriveStatus(array $statuses): string
    {
        if (empty($statuses)) {
            return 'Available';
        }

        $allFull = count($statuses) > 0 && collect($statuses)->every(fn ($value) => $value === 'Full');
        if ($allFull) {
            return 'Full';
        }

        $allMaintenance = collect($statuses)->every(fn ($value) => $value === 'Under Maintenance');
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
