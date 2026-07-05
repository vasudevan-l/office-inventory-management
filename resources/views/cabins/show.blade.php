<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $cabin->cabin_number }}</h1>
            <a href="{{ route('cabins.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-lg font-semibold mb-2">Cabin Information</h2>
                <p><strong>Building:</strong> {{ $cabin->floor->building->name }}</p>
                <p><strong>Floor:</strong> {{ $cabin->floor->floor_name }} (Floor {{ $cabin->floor->floor_number }})</p>
                <p><strong>Capacity:</strong> {{ $cabin->capacity_seats }} seats</p>
                <p><strong>Monthly Rent:</strong> ${{ number_format($cabin->monthly_rent, 2) }}</p>
            </div>
            <div>
                @if($cabin->status == 'Available')
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-lg">{{ $cabin->status }}</span>
                @elseif($cabin->status == 'Reserved')
                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-lg">{{ $cabin->status }}</span>
                @elseif($cabin->status == 'Occupied')
                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-lg">{{ $cabin->status }}</span>
                @else
                    <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded text-lg">{{ $cabin->status }}</span>
                @endif
            </div>
        </div>
        
        <div class="border-t pt-4">
            <h3 class="font-medium mb-2">Amenities</h3>
            <div class="flex flex-wrap gap-2">
                @if($cabin->is_furnished)
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">✓ Furnished</span>
                @endif
                @if($cabin->has_meeting_room)
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">✓ Meeting Room</span>
                @endif
                @if($cabin->has_parking)
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">✓ Parking</span>
                @endif
                @if(!$cabin->is_furnished && !$cabin->has_meeting_room && !$cabin->has_parking)
                    <span class="text-gray-500">No amenities</span>
                @endif
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
