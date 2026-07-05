<?php

namespace App\Observers;

use App\Models\Cabin;

class CabinObserver
{
    public function saved(Cabin $cabin): void
    {
        $cabin->loadMissing('floor.building');

        if ($cabin->floor) {
            $cabin->floor->recalculateStatus();

            if ($cabin->floor->building) {
                $cabin->floor->building->recalculateStatus();
            }
        }
    }

    public function deleted(Cabin $cabin): void
    {
        $cabin->loadMissing('floor.building');

        if ($cabin->floor) {
            $cabin->floor->recalculateStatus();

            if ($cabin->floor->building) {
                $cabin->floor->building->recalculateStatus();
            }
        }
    }
}
