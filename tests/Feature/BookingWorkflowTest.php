<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Cabin;
use App\Models\Floor;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_cabin_status_changes_recalculate_floor_and_building_status(): void
    {
        $building = Building::create([
            'name' => 'Tower A',
            'door_number' => '10',
            'street_name' => 'Main Street',
            'city' => 'Bengaluru',
            'state' => 'KA',
            'pincode' => '560001',
            'images' => ['https://example.com/1.jpg'],
            'status' => 'Available',
        ]);

        $floor = Floor::create([
            'building_id' => $building->id,
            'floor_number' => 1,
            'floor_name' => 'First Floor',
            'status' => 'Available',
        ]);

        $cabinOne = Cabin::create([
            'floor_id' => $floor->id,
            'cabin_number' => 'A-1',
            'capacity_seats' => 4,
            'is_furnished' => true,
            'has_meeting_room' => false,
            'has_parking' => false,
            'monthly_rent' => 1200,
            'status' => 'Available',
        ]);

        $cabinTwo = Cabin::create([
            'floor_id' => $floor->id,
            'cabin_number' => 'A-2',
            'capacity_seats' => 4,
            'is_furnished' => true,
            'has_meeting_room' => false,
            'has_parking' => false,
            'monthly_rent' => 1200,
            'status' => 'Available',
        ]);

        $cabinOne->update(['status' => 'Occupied']);
        $cabinTwo->update(['status' => 'Booked']);

        $floor->refresh();
        $building->refresh();

        $this->assertSame('Full', $floor->status);
        $this->assertSame('Full', $building->status);
    }

    public function test_booking_creation_updates_cabin_status(): void
    {
        $user = User::factory()->create();
        $building = Building::create([
            'name' => 'Tower B',
            'door_number' => '20',
            'street_name' => 'Market Road',
            'city' => 'Chennai',
            'state' => 'TN',
            'pincode' => '600001',
            'images' => ['https://example.com/2.jpg'],
            'status' => 'Available',
        ]);

        $floor = Floor::create([
            'building_id' => $building->id,
            'floor_number' => 2,
            'floor_name' => 'Second Floor',
            'status' => 'Available',
        ]);

        $cabin = Cabin::create([
            'floor_id' => $floor->id,
            'cabin_number' => 'B-1',
            'capacity_seats' => 6,
            'is_furnished' => true,
            'has_meeting_room' => true,
            'has_parking' => false,
            'monthly_rent' => 1800,
            'status' => 'Available',
        ]);

        $requirement = Requirement::create([
            'client_name' => 'Client Test',
            'client_email' => 'client@example.com',
            'seats_needed' => 4,
            'budget' => 2000,
            'preferred_building_id' => $building->id,
            'needs_meeting_room' => true,
            'needs_parking' => false,
            'needs_furnished' => true,
        ]);

        $this->actingAs($user)
            ->post(route('bookings.store', ['requirement' => $requirement, 'cabin' => $cabin]), [
                'action' => 'reserve',
                'scheduled_visit_date' => '2026-07-10',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'requirement_id' => $requirement->id,
            'cabin_id' => $cabin->id,
            'status' => 'Reserved',
        ]);

        $cabin->refresh();
        $this->assertSame('Reserved', $cabin->status);
        $this->assertInstanceOf(Booking::class, $requirement->bookings()->first());
    }
}
