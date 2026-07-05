@extends('layouts.client')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Hello, {{ $requirement->client_name }}! 👋
            </h1>
            <p class="text-xl text-gray-600">
                Based on your requirements, we found {{ $matchedCabins->count() }} perfect workspace matches for you.
            </p>
            <p class="text-sm text-gray-500 mt-2">
                These recommendations expire on {{ $requirement->expires_at->format('F j, Y') }}
            </p>
        </div>

        <!-- Your Requirements Summary -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Your Requirements</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-indigo-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-indigo-600">{{ $requirement->seats_needed }}</div>
                    <div class="text-sm text-indigo-700">Seats Needed</div>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">${{ number_format($requirement->budget) }}</div>
                    <div class="text-sm text-green-700">Monthly Budget</div>
                </div>
                <div class="bg-purple-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-purple-600">
                        {{ $requirement->preferredBuilding ? $requirement->preferredBuilding->name : 'Any Building' }}
                    </div>
                    <div class="text-sm text-purple-700">Preferred Location</div>
                </div>
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-blue-600">
                        {{ $requirement->needs_meeting_room + $requirement->needs_parking + $requirement->needs_furnished }}
                    </div>
                    <div class="text-sm text-blue-700">Amenities Required</div>
                </div>
            </div>
        </div>

        <!-- Cabin Recommendations -->
        @if($matchedCabins->count() > 0)
            <div class="space-y-6">
                @foreach($matchedCabins as $index => $cabin)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Match Badge -->
                        @if($index === 0)
                            <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-lg">🏆 Best Match</span>
                                    <span class="text-2xl font-bold">{{ $cabin->match_score }}%</span>
                                </div>
                            </div>
                        @elseif($cabin->match_score >= 70)
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-6 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-lg">⭐ Great Fit</span>
                                    <span class="text-2xl font-bold">{{ $cabin->match_score }}%</span>
                                </div>
                            </div>
                        @elseif($cabin->match_score >= 40)
                            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-6 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-lg">👍 Good Option</span>
                                    <span class="text-2xl font-bold">{{ $cabin->match_score }}%</span>
                                </div>
                            </div>
                        @else
                            <div class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-lg">📋 Alternative</span>
                                    <span class="text-2xl font-bold">{{ $cabin->match_score }}%</span>
                                </div>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Left: Cabin Details -->
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $cabin->cabin_number }}</h3>
                                    <p class="text-gray-600 mb-4">
                                        {{ $cabin->floor->building->name }} • {{ $cabin->floor->floor_name }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-4">
                                        {{ $cabin->floor->building->door_number }}, {{ $cabin->floor->building->street_name }}, {{ $cabin->floor->building->city }}, {{ $cabin->floor->building->state }} - {{ $cabin->floor->building->pincode }}
                                    </p>
                                    @if(!empty($cabin->floor->building->images))
                                        <div class="flex gap-2 overflow-x-auto mb-4">
                                            @foreach($cabin->floor->building->images as $image)
                                                <img src="{{ $image }}" alt="Building image" class="h-24 w-32 object-cover rounded-lg">
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                    <div class="space-y-3">
                                        <div class="flex items-center text-gray-700">
                                            <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <span class="font-medium">{{ $cabin->capacity_seats }} seats</span>
                                        </div>
                                        
                                        <div class="flex items-center text-gray-700">
                                            <svg class="w-5 h-5 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="font-medium">${{ number_format($cabin->monthly_rent) }}/month</span>
                                        </div>
                                    </div>

                                    <!-- Amenities -->
                                    <div class="mt-6">
                                        <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Amenities</h4>
                                        <div class="flex flex-wrap gap-2">
                                            @if($cabin->is_furnished)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Furnished
                                                </span>
                                            @endif
                                            @if($cabin->has_meeting_room)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Meeting Room
                                                </span>
                                            @endif
                                            @if($cabin->has_parking)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Parking
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: CTA -->
                                <div class="flex flex-col justify-center items-center md:items-end space-y-4">
                                    <a href="mailto:info@officespace.com?subject=I'm interested in {{ $cabin->cabin_number }}&body=Hi, I'm interested in cabin {{ $cabin->cabin_number }} at {{ $cabin->floor->building->name }}." 
                                       class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200 shadow-lg hover:shadow-xl">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        I'm Interested
                                    </a>
                                    
                                    <a href="mailto:info@officespace.com?subject=Schedule a visit to {{ $cabin->cabin_number }}&body=Hi, I'd like to schedule a visit to see cabin {{ $cabin->cabin_number }} at {{ $cabin->floor->building->name }}." 
                                       class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 border-2 border-indigo-600 text-base font-medium rounded-xl text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Schedule a Visit
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-yellow-50 border-2 border-yellow-200 rounded-2xl p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-yellow-800 mb-2">No Perfect Matches Found</h3>
                <p class="text-yellow-700">We couldn't find cabins that perfectly match your requirements. Please contact us directly to discuss custom options.</p>
                <a href="mailto:info@officespace.com" class="inline-flex items-center mt-4 px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                    Contact Us
                </a>
            </div>
        @endif
    </div>
@endsection
