<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Submit Workspace Requirement</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('requirements.store') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('client_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Client Email</label>
                    <input type="email" name="client_email" value="{{ old('client_email') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('client_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Seats Needed</label>
                    <input type="number" name="seats_needed" value="{{ old('seats_needed') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required min="1">
                    @error('seats_needed')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Budget ($)</label>
                    <input type="number" name="budget" value="{{ old('budget') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required min="0" step="0.01">
                    @error('budget')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Building (Optional)</label>
                    <select name="preferred_building_id" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">No Preference</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}" {{ old('preferred_building_id') == $building->id ? 'selected' : '' }}>{{ $building->name }}</option>
                        @endforeach
                    </select>
                    @error('preferred_building_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred City (Optional)</label>
                    <select name="preferred_city" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">No Preference</option>
                        @foreach($buildings->pluck('city')->filter()->unique() as $city)
                            <option value="{{ $city }}" {{ old('preferred_city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                    @error('preferred_city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="flex items-center mb-2">
                        <input type="checkbox" name="needs_meeting_room" value="1" {{ old('needs_meeting_room') ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Need Meeting Room</span>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="flex items-center mb-2">
                        <input type="checkbox" name="needs_parking" value="1" {{ old('needs_parking') ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Need Parking</span>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="flex items-center mb-2">
                        <input type="checkbox" name="needs_furnished" value="1" {{ old('needs_furnished') ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Need Furnished Cabin</span>
                    </label>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('requirements.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit & Find Matches</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</x-app-layout>
