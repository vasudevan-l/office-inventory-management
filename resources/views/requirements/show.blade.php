<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Requirement Details</h1>
            <a href="{{ route('requirements.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Client Information</h2>
        <div class="grid grid-cols-2 gap-4">
            <p><strong>Client Name:</strong> {{ $requirement->client_name }}</p>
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
            <p><strong>Submitted:</strong> {{ $requirement->created_at->format('M d, Y - g:i A') }}</p>
            <p><strong>Expires:</strong> {{ $requirement->expires_at ? $requirement->expires_at->format('M d, Y - g:i A') : 'N/A' }}</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Matched Cabins</h2>
        @if($matchedCabins->count() > 0)
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($matchedCabins as $cabin)
                    <div class="border rounded-lg p-4">
                        <p class="font-semibold">{{ $cabin->cabin_number }}</p>
                        <p class="text-sm text-gray-600">{{ $cabin->floor->building->name }} • {{ $cabin->floor->floor_name }}</p>
                        <p class="text-sm text-gray-600">Match Score: {{ $cabin->match_score }}%</p>
                        <form action="{{ route('bookings.store', ['requirement' => $requirement, 'cabin' => $cabin]) }}" method="POST" class="mt-3 space-y-2">
                            @csrf
                            <select name="action" class="w-full border rounded px-2 py-1 text-sm">
                                <option value="visit">Schedule Visit</option>
                                <option value="reserve">Reserve</option>
                                <option value="book">Book</option>
                            </select>
                            <input type="date" name="scheduled_visit_date" class="w-full border rounded px-2 py-1 text-sm">
                            <button class="w-full bg-green-600 text-white px-3 py-2 rounded text-sm">Submit Booking</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-600">No cabin suggestions yet.</p>
        @endif
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Bookings</h2>
        @if($requirement->bookings->count() > 0)
            <div class="space-y-3">
                @foreach($requirement->bookings as $booking)
                    <div class="border rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-medium">{{ $booking->cabin->cabin_number }} - {{ $booking->cabin->floor->building->name }}</p>
                                <p class="text-sm text-gray-600">Status: {{ $booking->status }}</p>
                            </div>
                            <form action="{{ route('bookings.update', $booking) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border rounded px-2 py-1 text-sm">
                                    @foreach(['Visit Scheduled','Reserved','Booked','Cancelled'] as $status)
                                        <option value="{{ $status }}" {{ $booking->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="bg-indigo-600 text-white px-3 py-1 rounded text-sm">Update</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-600">No bookings yet.</p>
        @endif
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Client Share Link</h2>
        <p class="text-sm text-gray-600 mb-3">Share this link with the client to view their personalized cabin recommendations:</p>
        <div class="flex gap-2">
            <input type="text" 
                   readonly 
                   value="{{ route('client.view', $requirement->access_token) }}" 
                   id="client-link"
                   class="flex-1 border border-gray-300 rounded-md px-3 py-2 bg-gray-50 text-sm">
            <button onclick="copyClientLink()" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                Copy Link
            </button>
        </div>
        @if($requirement->expires_at && $requirement->expires_at->isPast())
            <p class="text-red-500 text-sm mt-2">⚠️ This link has expired</p>
        @endif
    </div>

    <script>
    function copyClientLink() {
        const linkInput = document.getElementById('client-link');
        linkInput.select();
        linkInput.setSelectionRange(0, 99999);
        
        navigator.clipboard.writeText(linkInput.value).then(function() {
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = 'Copied!';
            button.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            
            setTimeout(function() {
                button.textContent = originalText;
                button.classList.remove('bg-green-600', 'hover:bg-green-700');
                button.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
            }, 2000);
        }).catch(function(err) {
            console.error('Failed to copy: ', err);
            alert('Failed to copy link. Please select and copy manually.');
        });
    }
    </script>
</x-app-layout>
