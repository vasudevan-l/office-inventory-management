<?php

namespace App\Services;

use App\Models\Cabin;
use App\Models\Requirement;
use Illuminate\Support\Collection;

class CabinMatchingService
{
    public function matchCabins(Requirement $requirement): Collection
    {
        $cabins = Cabin::whereIn('status', ['Available', 'Reserved'])
            ->with('floor.building')
            ->get();

        $scoredCabins = $cabins->map(function ($cabin) use ($requirement) {
            $score = 0;

            if ($cabin->capacity_seats >= $requirement->seats_needed) {
                $score += 30;
            }

            if ($cabin->monthly_rent <= $requirement->budget) {
                $score += 20;
            }

            if ($requirement->preferred_building_id && $cabin->floor->building_id === $requirement->preferred_building_id) {
                $score += 15;
            }

            if ($requirement->preferred_city && $cabin->floor->building->city === $requirement->preferred_city) {
                $score += 15;
            }

            if ($requirement->needs_meeting_room && $cabin->has_meeting_room) {
                $score += 10;
            }

            if ($requirement->needs_parking && $cabin->has_parking) {
                $score += 10;
            }

            if ($requirement->needs_furnished && $cabin->is_furnished) {
                $score += 10;
            }

            $cabin->match_score = $score;
            return $cabin;
        });

        return $scoredCabins->sortByDesc('match_score')->take(5);
    }
}
