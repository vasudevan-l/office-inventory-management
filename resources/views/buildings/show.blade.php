<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $building->name }}</h1>
            <a href="{{ route('buildings.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Building Information</h2>
        <p><strong>Address:</strong> {{ $building->door_number }}, {{ $building->street_name }}, {{ $building->city }}, {{ $building->state }} - {{ $building->pincode }}</p>
        <p><strong>Status:</strong> {{ $building->status }}</p>
        <p><strong>Total Floors:</strong> {{ $building->floors->count() }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">Floors & Cabins</h2>
        @foreach($building->floors as $floor)
            <div class="border rounded-lg mb-4 overflow-hidden">
                <div class="bg-gray-50 p-4 cursor-pointer flex justify-between items-center" onclick="toggleFloor({{ $floor->id }})">
                    <h3 class="font-medium">Floor {{ $floor->floor_number }} - {{ $floor->floor_name }}</h3>
                    <span class="text-gray-500">{{ $floor->cabins->count() }} cabins • {{ $floor->status }}</span>
                </div>
                <div id="floor-{{ $floor->id }}" class="hidden p-4">
                    @foreach($floor->cabins as $cabin)
                        <div class="border-b last:border-0 py-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="font-medium">{{ $cabin->cabin_number }}</span>
                                    <span class="text-gray-500 ml-2">{{ $cabin->capacity_seats }} seats</span>
                                    <span class="text-gray-500 ml-2">${{ number_format($cabin->monthly_rent, 2) }}/month</span>
                                </div>
                                <div>
                                    @if($cabin->status == 'Available')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">{{ $cabin->status }}</span>
                                    @elseif($cabin->status == 'Reserved')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">{{ $cabin->status }}</span>
                                    @elseif($cabin->status == 'Occupied')
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">{{ $cabin->status }}</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">{{ $cabin->status }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 mt-1">
                                @if($cabin->is_furnished) <span class="mr-2">✓ Furnished</span> @endif
                                @if($cabin->has_meeting_room) <span class="mr-2">✓ Meeting Room</span> @endif
                                @if($cabin->has_parking) <span class="mr-2">✓ Parking</span> @endif
                            </div>
                        </div>
                    @endforeach
                    @if($floor->cabins->count() == 0)
                        <p class="text-gray-500">No cabins on this floor.</p>
                    @endif
                </div>
            </div>
        @endforeach
        @if($building->floors->count() == 0)
            <p class="text-gray-500">No floors in this building.</p>
        @endif
        </div>
    </div>

    <script>
    function toggleFloor(floorId) {
        const element = document.getElementById('floor-' + floorId);
        element.classList.toggle('hidden');
    }
    </script>
</x-app-layout>
