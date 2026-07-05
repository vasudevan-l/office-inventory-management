<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Edit Building</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="max-w-md">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('buildings.update', $building) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name', $building->name) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Door Number</label>
                    <input type="text" name="door_number" value="{{ old('door_number', $building->door_number) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('door_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Street Name</label>
                    <input type="text" name="street_name" value="{{ old('street_name', $building->street_name) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('street_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                    <input type="text" name="city" value="{{ old('city', $building->city) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                    <input type="text" name="state" value="{{ old('state', $building->state) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('state')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $building->pincode) }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('pincode')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Images (comma separated URLs)</label>
                    <input type="text" name="images" value="{{ old('images', is_array($building->images) ? implode($building->images, ',') : $building->images) }}" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    @error('images')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('buildings.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</x-app-layout>
