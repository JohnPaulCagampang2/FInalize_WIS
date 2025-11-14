{{-- resources/views/admin/health-workers/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Health Worker Details')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.health-workers.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-gray-800">👨‍⚕️ Health Worker Profile</h1>
                <p class="text-gray-600 mt-1">Complete information and performance stats</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Worker Info Card -->
        <div class="bg-white rounded-2xl shadow-md p-8 mb-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center shadow-lg">
                        <span class="text-white text-4xl font-bold">{{ strtoupper(substr($healthWorker->full_name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $healthWorker->full_name }}</h2>
                        <p class="text-gray-600 mt-1 text-lg">@{{ $healthWorker->username }}</p>
                        <div class="flex items-center space-x-4 mt-3">
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                📍 {{ $healthWorker->purok }}
                            </span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                👨‍⚕️ Health Worker
                            </span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-sm font-semibold rounded-full flex items-center">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                                Active
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-3">
                            📅 Joined {{ $healthWorker->created_at->format('F d, Y') }} ({{ $healthWorker->created_at->diffForHumans() }})
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-blue-100 text-sm font-semibold uppercase tracking-wide">💉 Total Vaccinations</p>
                <p class="text-5xl font-bold mt-2">{{ $totalVaccinations }}</p>
                <p class="text-blue-100 text-xs mt-2">All time</p>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-purple-100 text-sm font-semibold uppercase tracking-wide">🐕 Dogs in Purok</p>
                <p class="text-5xl font-bold mt-2">{{ $dogsInPurok }}</p>
                <p class="text-purple-100 text-xs mt-2">{{ $healthWorker->purok }}</p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-green-100 text-sm font-semibold uppercase tracking-wide">✓ Vaccinated Dogs</p>
                <p class="text-5xl font-bold mt-2">{{ $vaccinatedDogs }}</p>
                <p class="text-green-100 text-xs mt-2">In assigned purok</p>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-orange-100 text-sm font-semibold uppercase tracking-wide">📊 Coverage Rate</p>
                <p class="text-5xl font-bold mt-2">{{ $coverageRate }}%</p>
                <p class="text-orange-100 text-xs mt-2">Purok coverage</p>
            </div>
        </div>

        <!-- Recent Vaccinations -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-600">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <span class="mr-2">💉</span> Recent Vaccination Records
                </h3>
            </div>

            @if($recentVaccinations->count() > 0)
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($recentVaccinations as $vaccination)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-2xl">🐕</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $vaccination->dog->dog_name }}</p>
                                    <p class="text-sm text-gray-500">
                                        Owner: {{ $vaccination->dog->owner ? $vaccination->dog->owner->full_name : $vaccination->dog->owner_name }}
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $vaccination->dog->purok }}</p>
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="font-semibold text-gray-800">{{ $vaccination->vaccineType->name }}</p>
                                <p class="text-sm text-gray-500">{{ $vaccination->vaccination_date->format('M d, Y') }}</p>
                                <p class="text-xs text-gray-400">{{ $vaccination->vaccination_date->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    ✓ Completed
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-12 text-center text-gray-500">
                    <div class="text-6xl mb-3">💉</div>
                    <p class="text-lg font-medium">No vaccination records yet</p>
                    <p class="text-sm text-gray-400 mt-1">This health worker hasn't administered any vaccinations</p>
                </div>
            @endif
        </div>

        <!-- Purok Overview -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">📍 {{ $healthWorker->purok }} Overview</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-purple-50 rounded-xl p-6 text-center">
                    <div class="text-4xl mb-2">🐕</div>
                    <div class="text-3xl font-bold text-purple-600">{{ $dogsInPurok }}</div>
                    <div class="text-sm text-gray-600 mt-1">Total Dogs</div>
                </div>
                <div class="bg-green-50 rounded-xl p-6 text-center">
                    <div class="text-4xl mb-2">✓</div>
                    <div class="text-3xl font-bold text-green-600">{{ $vaccinatedDogs }}</div>
                    <div class="text-sm text-gray-600 mt-1">Vaccinated</div>
                </div>
                <div class="bg-red-50 rounded-xl p-6 text-center">
                    <div class="text-4xl mb-2">✗</div>
                    <div class="text-3xl font-bold text-red-600">{{ $dogsInPurok - $vaccinatedDogs }}</div>
                    <div class="text-sm text-gray-600 mt-1">Not Vaccinated</div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('admin.health-workers.index') }}" 
               class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to All Health Workers
            </a>
        </div>
    </div>
</div>
@endsection