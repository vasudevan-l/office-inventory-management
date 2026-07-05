<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Cabin;
use App\Models\Floor;
use App\Models\Requirement;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $building1 = Building::create([
            'name' => 'Tech Park Tower',
            'door_number' => '123',
            'street_name' => 'Innovation Drive',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'images' => ['https://images.unsplash.com/photo-1497366754035-f200968a6e72', 'https://images.unsplash.com/photo-1497366811353-6870744d04b2'],
            'status' => 'Available'
        ]);

        $building2 = Building::create([
            'name' => 'Business Center Plaza',
            'door_number' => '456',
            'street_name' => 'Commerce Street',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
            'images' => ['https://images.unsplash.com/photo-1486406146926-c627a92ad1ab', 'https://images.unsplash.com/photo-1460317442991-0ec209397118'],
            'status' => 'Available'
        ]);

        $building1Floors = [
            ['floor_number' => 1, 'floor_name' => 'Ground Floor'],
            ['floor_number' => 2, 'floor_name' => 'First Floor'],
            ['floor_number' => 3, 'floor_name' => 'Second Floor']
        ];

        $building2Floors = [
            ['floor_number' => 1, 'floor_name' => 'Lobby Level'],
            ['floor_number' => 2, 'floor_name' => 'Executive Floor'],
            ['floor_number' => 3, 'floor_name' => 'Penthouse Level']
        ];

        $b1FloorIds = [];
        foreach ($building1Floors as $floorData) {
            $floor = Floor::create([
                'building_id' => $building1->id,
                'floor_number' => $floorData['floor_number'],
                'floor_name' => $floorData['floor_name'],
                'status' => 'Available'
            ]);
            $b1FloorIds[] = $floor->id;
        }

        $b2FloorIds = [];
        foreach ($building2Floors as $floorData) {
            $floor = Floor::create([
                'building_id' => $building2->id,
                'floor_number' => $floorData['floor_number'],
                'floor_name' => $floorData['floor_name'],
                'status' => 'Available'
            ]);
            $b2FloorIds[] = $floor->id;
        }

        $this->createCabinsForFloor($b1FloorIds[0], 4, 'A', ['Available', 'Reserved', 'Maintenance']);
        $this->createCabinsForFloor($b1FloorIds[1], 5, 'B', ['Available', 'Occupied', 'Maintenance']);
        $this->createCabinsForFloor($b1FloorIds[2], 4, 'C', ['Available', 'Maintenance']);

        $this->createCabinsForFloor($b2FloorIds[0], 5, 'D', ['Available', 'Reserved']);
        $this->createCabinsForFloor($b2FloorIds[1], 4, 'E', ['Occupied', 'Available']);
        $this->createCabinsForFloor($b2FloorIds[2], 5, 'F', ['Available', 'Occupied']);

        $requirement = Requirement::create([
            'client_name' => 'Ravi Kumar',
            'client_email' => 'ravi@example.com',
            'seats_needed' => 4,
            'budget' => 2500,
            'preferred_building_id' => $building1->id,
            'preferred_city' => 'Bengaluru',
            'needs_meeting_room' => true,
            'needs_parking' => false,
            'needs_furnished' => true,
        ]);

        $cabin = Cabin::where('cabin_number', 'A-1')->first();
        if ($cabin) {
            Booking::create([
                'requirement_id' => $requirement->id,
                'cabin_id' => $cabin->id,
                'status' => 'Reserved',
                'scheduled_visit_date' => now()->addDays(3)->toDateString(),
            ]);
            $cabin->update(['status' => 'Reserved']);
        }

        $requirementTwo = Requirement::create([
            'client_name' => 'Anjali Menon',
            'client_email' => 'anjali@example.com',
            'seats_needed' => 2,
            'budget' => 1800,
            'preferred_building_id' => $building2->id,
            'preferred_city' => 'Chennai',
            'needs_meeting_room' => false,
            'needs_parking' => true,
            'needs_furnished' => false,
        ]);

        $cabinTwo = Cabin::where('cabin_number', 'D-1')->first();
        if ($cabinTwo) {
            Booking::create([
                'requirement_id' => $requirementTwo->id,
                'cabin_id' => $cabinTwo->id,
                'status' => 'Booked',
                'scheduled_visit_date' => now()->addDays(1)->toDateString(),
            ]);
            $cabinTwo->update(['status' => 'Occupied']);
        }
    }

    private function createCabinsForFloor($floorId, $count, $prefix, array $statuses): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $capacity = rand(2, 20);
            $rent = $capacity * rand(150, 300);
            $status = $statuses[array_rand($statuses)];

            Cabin::create([
                'floor_id' => $floorId,
                'cabin_number' => "{$prefix}-{$i}",
                'capacity_seats' => $capacity,
                'is_furnished' => (bool) rand(0, 1),
                'has_meeting_room' => (bool) rand(0, 1),
                'has_parking' => (bool) rand(0, 1),
                'monthly_rent' => $rent,
                'status' => $status
            ]);
        }
    }
}
