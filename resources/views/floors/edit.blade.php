<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Edit Floor</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="max-w-md">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('floors.update', $floor) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Building</label>
                    <select name="building_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        <option value="">Select Building</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}" {{ old('building_id', $floor->building_id) == $building->id ? 'selected' : '' }}>{{ $building->name }}</option>
                        @endforeach
                    </select>
                    @error('building_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Floor Number</label>
                    <input type="number" name="floor_number" value="{{ old('floor_number', $floor->floor_number) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required min="1">
                    @error('floor_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Floor Name</label>
                    <input type="text" name="floor_name" value="{{ old('floor_name', $floor->floor_name) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('floor_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('floors.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</x-app-layout>
