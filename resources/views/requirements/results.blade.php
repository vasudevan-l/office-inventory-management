<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Matching Cabins</h1>
            <a href="{{ route('requirements.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">New Search</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Your Requirements</h2>
        <div class="grid grid-cols-2 gap-4">
            <p><strong>Client:</strong> {{ $requirement->client_name }}</p>
            <p><strong>Email:</strong> {{ $requirement->client_email }}</p>
            <p><strong>Seats Needed:</strong> {{ $requirement->seats_needed }}</p>
            <p><strong>Budget:</strong> ${{ number_format($requirement->budget, 2) }}</p>
            <p><strong>Preferred Building:</strong> {{ $requirement->preferredBuilding ? $requirement->preferredBuilding->name : 'None' }}</p>
            <p>
                <strong>Amenities Needed:</strong>
                @if($requirement->needs_meeting_room) <span class="ml-1">Meeting Room</span> @endif
                @if($requirement->needs_parking) <span class="ml-1">Parking</span> @endif
                @if($requirement->needs_furnished) <span class="ml-1">Furnished</span> @endif
                @if(!$requirement->needs_meeting_room && !$requirement->needs_parking && !$requirement->needs_furnished) <span class="ml-1">None</span> @endif
            </p>
        </div>
    </div>

    <div class="mb-4">
        <h2 class="text-xl font-bold">Top {{ $matchedCabins->count() }} Matching Cabins</h2>
    </div>

    @if($matchedCabins->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($matchedCabins as $cabin)
                <div class="bg-white shadow rounded-lg p-6 border-2 {{ $cabin->match_score >= 70 ? 'border-green-500' : ($cabin->match_score >= 40 ? 'border-yellow-500' : 'border-gray-300') }}">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold">{{ $cabin->cabin_number }}</h3>
                            <p class="text-gray-600 text-sm">{{ $cabin->floor->building->name }}</p>
                            <p class="text-gray-500 text-sm">{{ $cabin->floor->floor_name }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold {{ $cabin->match_score >= 70 ? 'text-green-600' : ($cabin->match_score >= 40 ? 'text-yellow-600' : 'text-gray-600') }}">
                                {{ $cabin->match_score }}%
                            </div>
                            <div class="text-xs text-gray-500">Match Score</div>
                        </div>
                    </div>

                    <div class="space-y-2 mb-4">
                        <p class="text-sm"><strong>Capacity:</strong> {{ $cabin->capacity_seats }} seats</p>
                        <p class="text-sm"><strong>Monthly Rent:</strong> ${{ number_format($cabin->monthly_rent, 2) }}</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            @if($cabin->is_furnished)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Furnished</span>
                            @endif
                            @if($cabin->has_meeting_room)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Meeting Room</span>
                            @endif
                            @if($cabin->has_parking)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Parking</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('bookings.store', ['requirement' => $requirement, 'cabin' => $cabin]) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                            <select name="action" class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="visit">Schedule Visit</option>
                                <option value="reserve">Reserve</option>
                                <option value="book">Book</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Visit Date (Optional)</label>
                            <input type="date" name="scheduled_visit_date" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Submit Booking
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            No matching cabins found for your requirements. Try adjusting your criteria.
        </div>
    @endif
        </div>
    </div>
</x-app-layout>
