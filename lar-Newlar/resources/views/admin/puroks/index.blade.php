{{-- resources/views/admin/puroks/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Barangay Bato - All Puroks')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-800">🏘️ Barangay Rato - Coverage Areas</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">View all 7 Puroks with registered dogs and owners</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Overall Summary (Top) -->
        <div class="mb-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
            <h3 class="text-2xl font-bold mb-4">📊 Barangay Rato Overview</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">7</div>
                    <p class="text-sm text-white/80 mt-1">Total Puroks</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $totalDogs }}</div>
                    <p class="text-sm text-white/80 mt-1">Total Dogs</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $totalVaccinated }}</div>
                    <p class="text-sm text-white/80 mt-1">Vaccinated Dogs</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $overallCoverage }}%</div>
                    <p class="text-sm text-white/80 mt-1">Overall Coverage</p>
                </div>
            </div>
        </div>

        <!-- Puroks Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $purokName)
            @php
                $purokDogs = $dogs->where('purok', $purokName);
                $dogsCount = $purokDogs->count();
                $vaccinatedCount = $purokDogs->filter(function($dog) {
                    return $dog->vaccinations_count > 0;
                })->count();
                $coverage = $dogsCount > 0 ? round(($vaccinatedCount / $dogsCount) * 100) : 0;
            @endphp
            
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300">
                <!-- Purok Header -->
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ $purokName }}</h3>
                            <p class="text-blue-100 text-sm mt-1">{{ $dogsCount }} registered dog{{ $dogsCount != 1 ? 's' : '' }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-white">{{ $coverage }}%</div>
                            <p class="text-blue-100 text-xs">Coverage</p>
                        </div>
                    </div>
                </div>

                <!-- Dogs List -->
                <div class="p-6">
                    @if($purokDogs->count() > 0)
                        <div class="space-y-3">
                            @foreach($purokDogs->take(5) as $dog)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 text-xl">🐕</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $dog->dog_name }}</p>
                                        <p class="text-xs text-gray-500">
                                            Owner: 
                                            <span class="font-medium text-gray-700">
                                                {{ $dog->owner ? $dog->owner->full_name : $dog->owner_name }}
                                            </span>
                                        </p>
                                        <p class="text-xs text-gray-400">{{ $dog->breed }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($dog->vaccinations_count > 0)
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                            ✓ Vaccinated ({{ $dog->vaccinations_count }})
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                                            Not Vaccinated
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @endforeach

                            @if($purokDogs->count() > 5)
                            <div class="text-center pt-2">
                                <a href="{{ route('admin.dogs.index', ['purok' => $purokName]) }}" 
                                   class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center">
                                    View all {{ $purokDogs->count() }} dogs in {{ $purokName }}
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <div class="text-4xl mb-2">🐕</div>
                            <p class="text-sm">No dogs registered in this Purok yet</p>
                        </div>
                    @endif
                </div>

                <!-- Purok Summary -->
                <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-lg font-bold text-gray-800">{{ $dogsCount }}</div>
                            <div class="text-xs text-gray-600">Total Dogs</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-green-600">{{ $vaccinatedCount }}</div>
                            <div class="text-xs text-gray-600">Vaccinated</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-red-600">{{ $dogsCount - $vaccinatedCount }}</div>
                            <div class="text-xs text-gray-600">Pending</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection