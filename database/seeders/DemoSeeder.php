<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Cabin;
use App\Models\Floor;
use App\Models\Requirement;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = [
            [
                'name' => 'Cypress Business Hub',
                'door_number' => '310',
                'street_name' => 'Vittal Mallya Road',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'pincode' => '560001',
                'images' => [
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750',
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
                    'https://images.unsplash.com/photo-1494526585095-c41746248156',
                ],
            ],
            [
                'name' => 'Marina Tower',
                'door_number' => '45B',
                'street_name' => 'Anna Salai',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'pincode' => '600002',
                'images' => [
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
                    'https://images.unsplash.com/photo-1494526585095-c41746248156',
                    'https://images.unsplash.com/photo-1524758631624-e2822e304c36',
                ],
            ],
            [
                'name' => 'Pearl Plaza',
                'door_number' => '9A',
                'street_name' => 'Greams Road',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'pincode' => '600006',
                'images' => [
                    'https://images.unsplash.com/photo-1524758631624-e2822e304c36',
                    'https://images.unsplash.com/photo-1494526585095-c41746248156',
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750',
                ],
            ],
        ];

        $floorTemplates = [
            ['floor_number' => 1, 'floor_name' => 'Ground Floor'],
            ['floor_number' => 2, 'floor_name' => 'First Floor'],
            ['floor_number' => 3, 'floor_name' => 'Second Floor'],
            ['floor_number' => 4, 'floor_name' => 'Executive Floor'],
        ];

        $cabinTemplates = [
            ['capacity_seats' => 4, 'rent' => 2200, 'is_furnished' => true, 'has_meeting_room' => false, 'has_parking' => true],
            ['capacity_seats' => 6, 'rent' => 2800, 'is_furnished' => true, 'has_meeting_room' => true, 'has_parking' => true],
            ['capacity_seats' => 2, 'rent' => 1400, 'is_furnished' => false, 'has_meeting_room' => false, 'has_parking' => false],
            ['capacity_seats' => 8, 'rent' => 3600, 'is_furnished' => true, 'has_meeting_room' => true, 'has_parking' => false],
            ['capacity_seats' => 10, 'rent' => 4500, 'is_furnished' => true, 'has_meeting_room' => true, 'has_parking' => true],
            ['capacity_seats' => 12, 'rent' => 5200, 'is_furnished' => false, 'has_meeting_room' => true, 'has_parking' => true],
        ];

        $statusOptions = ['Available', 'Reserved', 'Occupied', 'Maintenance'];

        $createdBuildings = [];

        foreach ($buildings as $buildingData) {
            $building = Building::create(array_merge($buildingData, ['status' => 'Available']));

            $floors = [];
            foreach (array_slice($floorTemplates, 0, rand(3, 4)) as $floorIndex => $floorData) {
                $floors[] = Floor::create(array_merge($floorData, ['building_id' => $building->id, 'status' => 'Available']));
            }

            foreach ($floors as $floorIndex => $floor) {
                foreach (range(1, 5) as $cabinIndex) {
                    $template = $cabinTemplates[array_rand($cabinTemplates)];
                    $status = $statusOptions[array_rand($statusOptions)];

                    Cabin::create([
                        'floor_id' => $floor->id,
                        'cabin_number' => strtoupper(substr($building->name, 0, 1)).($floor->floor_number)."-{$cabinIndex}",
                        'capacity_seats' => $template['capacity_seats'],
                        'is_furnished' => $template['is_furnished'],
                        'has_meeting_room' => $template['has_meeting_room'],
                        'has_parking' => $template['has_parking'],
                        'monthly_rent' => $template['rent'],
                        'status' => $status,
                    ]);
                }
            }

            $createdBuildings[] = $building;
        }

        $requirements = [
            ['client_name' => 'Sana Reddy', 'client_email' => 'sana@example.com', 'seats_needed' => 4, 'budget' => 3000, 'preferred_building_id' => $createdBuildings[0]->id, 'preferred_city' => 'Bengaluru', 'needs_meeting_room' => true, 'needs_parking' => false, 'needs_furnished' => true],
            ['client_name' => 'Rohit Sharma', 'client_email' => 'rohit@example.com', 'seats_needed' => 2, 'budget' => 1800, 'preferred_building_id' => null, 'preferred_city' => 'Chennai', 'needs_meeting_room' => false, 'needs_parking' => true, 'needs_furnished' => false],
            ['client_name' => 'Neha Kapoor', 'client_email' => 'neha@example.com', 'seats_needed' => 8, 'budget' => 5000, 'preferred_building_id' => $createdBuildings[2]->id, 'preferred_city' => 'Chennai', 'needs_meeting_room' => true, 'needs_parking' => true, 'needs_furnished' => true],
            ['client_name' => 'Amit Bose', 'client_email' => 'amit@example.com', 'seats_needed' => 6, 'budget' => 3500, 'preferred_building_id' => $createdBuildings[1]->id, 'preferred_city' => 'Chennai', 'needs_meeting_room' => true, 'needs_parking' => false, 'needs_furnished' => false],
            ['client_name' => 'Priya Mehta', 'client_email' => 'priya@example.com', 'seats_needed' => 10, 'budget' => 6000, 'preferred_building_id' => null, 'preferred_city' => 'Bengaluru', 'needs_meeting_room' => false, 'needs_parking' => true, 'needs_furnished' => true],
            ['client_name' => 'Karan Jain', 'client_email' => 'karan@example.com', 'seats_needed' => 3, 'budget' => 2200, 'preferred_building_id' => $createdBuildings[0]->id, 'preferred_city' => null, 'needs_meeting_room' => false, 'needs_parking' => false, 'needs_furnished' => false],
        ];

        $createdRequirements = [];
        foreach ($requirements as $reqData) {
            $createdRequirements[] = Requirement::create($reqData);
        }

        $allCabins = Cabin::with('floor.building')->get();

        $bookings = [
            ['requirement' => $createdRequirements[0], 'cabin' => $allCabins->where('status', 'Available')->first(), 'status' => 'Reserved', 'scheduled_visit_date' => now()->addDays(2)->toDateString()],
            ['requirement' => $createdRequirements[1], 'cabin' => $allCabins->where('status', 'Available')->skip(1)->first(), 'status' => 'Visit Scheduled', 'scheduled_visit_date' => now()->addDays(5)->toDateString()],
            ['requirement' => $createdRequirements[2], 'cabin' => $allCabins->where('status', 'Reserved')->first(), 'status' => 'Booked', 'scheduled_visit_date' => now()->subDays(1)->toDateString()],
        ];

        foreach ($bookings as $bookingData) {
            if (! $bookingData['cabin']) {
                continue;
            }

            Booking::create([
                'requirement_id' => $bookingData['requirement']->id,
                'cabin_id' => $bookingData['cabin']->id,
                'status' => $bookingData['status'],
                'scheduled_visit_date' => $bookingData['scheduled_visit_date'],
            ]);

            if ($bookingData['status'] === 'Booked') {
                $bookingData['cabin']->update(['status' => 'Occupied']);
            }

            if ($bookingData['status'] === 'Reserved') {
                $bookingData['cabin']->update(['status' => 'Reserved']);
            }
        }
    }
}
