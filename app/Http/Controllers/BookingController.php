<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Requirement;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, Requirement $requirement, Cabin $cabin)
    {
        $request->validate([
            'action' => ['required', 'in:visit,reserve,book'],
            'scheduled_visit_date' => ['nullable', 'date'],
        ]);

        $status = match ($request->action) {
            'visit' => 'Visit Scheduled',
            'reserve' => 'Reserved',
            'book' => 'Booked',
        };

        $booking = Booking::create([
            'requirement_id' => $requirement->id,
            'cabin_id' => $cabin->id,
            'status' => $status,
            'scheduled_visit_date' => $request->scheduled_visit_date,
        ]);

        if ($status === 'Booked') {
            $cabin->update(['status' => 'Occupied']);
        } elseif ($status === 'Reserved') {
            $cabin->update(['status' => 'Reserved']);
        }

        return redirect()->back()->with('success', 'Booking request recorded successfully.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', 'in:Visit Scheduled,Reserved,Booked,Cancelled'],
        ]);

        $booking->update(['status' => $request->status]);

        if ($request->status === 'Booked') {
            $booking->cabin->update(['status' => 'Occupied']);
        } elseif ($request->status === 'Cancelled') {
            $booking->cabin->update(['status' => 'Available']);
        }

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }
}
