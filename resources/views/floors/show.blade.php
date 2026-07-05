<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $floor->floor_name }}</h1>
            <a href="{{ route('floors.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Floor Information</h2>
        <p><strong>Building:</strong> {{ $floor->building->name }}</p>
        <p><strong>Floor Number:</strong> {{ $floor->floor_number }}</p>
        <p><strong>Total Cabins:</strong> {{ $floor->cabins->count() }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">Cabins</h2>
        @foreach($floor->cabins as $cabin)
            <div class="border rounded-lg p-4 mb-4">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-medium">{{ $cabin->cabin_number }}</h3>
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
                <p class="text-gray-600">Capacity: {{ $cabin->capacity_seats }} seats | Rent: ${{ number_format($cabin->monthly_rent, 2) }}/month</p>
                <div class="text-sm text-gray-500 mt-2">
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
</x-app-layout>
