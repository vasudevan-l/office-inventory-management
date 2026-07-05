<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Edit Cabin</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="max-w-md">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('cabins.update', $cabin) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Floor</label>
                    <select name="floor_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        <option value="">Select Floor</option>
                        @foreach($floors as $floor)
                            <option value="{{ $floor->id }}" {{ old('floor_id', $cabin->floor_id) == $floor->id ? 'selected' : '' }}>
                                {{ $floor->building->name }} - Floor {{ $floor->floor_number }} ({{ $floor->floor_name }})
                            </option>
                        @endforeach
                    </select>
                    @error('floor_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cabin Number</label>
                    <input type="text" name="cabin_number" value="{{ old('cabin_number', $cabin->cabin_number) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('cabin_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity (Seats)</label>
                    <input type="number" name="capacity_seats" value="{{ old('capacity_seats', $cabin->capacity_seats) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required min="1">
                    @error('capacity_seats')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rent</label>
                    <input type="number" name="monthly_rent" value="{{ old('monthly_rent', $cabin->monthly_rent) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required min="0" step="0.01">
                    @error('monthly_rent')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="Available" {{ old('status', $cabin->status) == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="Reserved" {{ old('status', $cabin->status) == 'Reserved' ? 'selected' : '' }}>Reserved</option>
                        <option value="Occupied" {{ old('status', $cabin->status) == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                        <option value="Maintenance" {{ old('status', $cabin->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_furnished" value="1" {{ old('is_furnished', $cabin->is_furnished) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Furnished</span>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="has_meeting_room" value="1" {{ old('has_meeting_room', $cabin->has_meeting_room) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Has Meeting Room</span>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="has_parking" value="1" {{ old('has_parking', $cabin->has_parking) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Has Parking</span>
                    </label>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('cabins.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</x-app-layout>
