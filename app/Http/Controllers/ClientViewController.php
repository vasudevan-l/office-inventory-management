<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use App\Services\CabinMatchingService;
use Illuminate\Http\Request;

class ClientViewController extends Controller
{
    public function show($access_token)
    {
        $requirement = Requirement::where('access_token', $access_token)->firstOrFail();

        if ($requirement->expires_at && $requirement->expires_at->isPast()) {
            return view('client.expired');
        }

        $matchingService = new CabinMatchingService();
        $matchedCabins = $matchingService->matchCabins($requirement);

        return view('client.show', [
            'requirement' => $requirement,
            'matchedCabins' => $matchedCabins
        ]);
    }
}
