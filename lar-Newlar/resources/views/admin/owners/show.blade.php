{{-- resources/views/admin/owners/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Owner Details')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.owners.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-gray-800">👤 Owner Profile</h1>
                <p class="text-gray-600 mt-1">Complete information and dog records</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Owner Info Card -->
        <div class="bg-white rounded-2xl shadow-md p-8 mb-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-orange-400 to-pink-500 rounded-full flex items-center justify-center shadow-lg">
                        <span class="text-white text-4xl font-bold">{{ strtoupper(substr($owner->full_name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $owner->full_name }}</h2>
                        <p class="text-gray-600 mt-1 text-lg">@{{ $owner->username }}</p>
                        <div class="flex items-center space-x-4 mt-3">
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 text-sm font-semibold rounded-full">
                                📍 {{ $owner->purok }}
                            </span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                🐕 {{ $dogs->count() }} Dog{{ $dogs->count() != 1 ? 's' : '' }}
                            </span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                👤 Owner
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-3">
                            📅 Member since {{ $owner->created_at->format('F d, Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vaccination Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            @php
                $totalVaccinations = $dogs->sum(function($dog) { 
                    return $dog->vaccinations->count(); 
                });
                
                $upToDate = $dogs->filter(function($dog) {
                    $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                    return $latest && $latest->next_due_date && $latest->next_due_date->isFuture();
                })->count();
                
                $dueSoon = $dogs->filter(function($dog) {
                    $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                    if (!$latest || !$latest->next_due_date) return false;
                    return $latest->next_due_date->isFuture() && $latest->next_due_date->diffInDays() <= 30;
                })->count();
                
                $overdue = $dogs->filter(function($dog) {
                    $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                    return $latest && $latest->next_due_date && $latest->next_due_date->isPast();
                })->count();
            @endphp

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-blue-100 text-sm font-semibold uppercase tracking-wide">💉 Total Vaccinations</p>
                <p class="text-5xl font-bold mt-2">{{ $totalVaccinations }}</p>
                <p class="text-blue-100 text-xs mt-2">All time records</p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-green-100 text-sm font-semibold uppercase tracking-wide">✓ Up to Date</p>
                <p class="text-5xl font-bold mt-2">{{ $upToDate }}</p>
                <p class="text-green-100 text-xs mt-2">Current vaccinations</p>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-yellow-100 text-sm font-semibold uppercase tracking-wide">⚠️ Due Soon</p>
                <p class="text-5xl font-bold mt-2">{{ $dueSoon }}</p>
                <p class="text-yellow-100 text-xs mt-2">Within 30 days</p>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-red-100 text-sm font-semibold uppercase tracking-wide">🚨 Overdue</p>
                <p class="text-5xl font-bold mt-2">{{ $overdue }}</p>
                <p class="text-red-100 text-xs mt-2">Needs attention</p>
            </div>
        </div>

        <!-- Dogs List -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <span class="mr-2">🐕</span> Registered Dogs & Vaccination History
                </h3>
            </div>

            @forelse($dogs as $dog)
                <div class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Dog Header -->
                                <div class="flex items-center space-x-3 mb-4">
                                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-2xl">🐕</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-2xl font-bold text-gray-800">{{ $dog->dog_name }}</h4>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                                {{ $dog->breed }}
                                            </span>
                                            @php
                                                $latestVac = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                                            @endphp
                                            @if($latestVac && $latestVac->next_due_date)
                                                @if($latestVac->next_due_date->isPast())
                                                    <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">🚨 Overdue</span>
                                                @elseif($latestVac->next_due_date->diffInDays() <= 30)
                                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">⚠️ Due Soon</span>
                                                @else
                                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">✓ Up to Date</span>
                                                @endif
                                            @else
                                                <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">Never Vaccinated</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Dog Details -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600 mb-4 bg-gray-50 rounded-lg p-4">
                                    <div>
                                        <p class="font-medium text-gray-800 text-xs uppercase">📅 Born</p>
                                        <p class="mt-1">{{ date('F', mktime(0, 0, 0, $dog->birth_month, 1)) }} {{ $dog->birth_year }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-xs uppercase">🎂 Age</p>
                                        <p class="mt-1">{{ $dog->age['years'] }}y {{ $dog->age['months'] }}m</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-xs uppercase">📍 Location</p>
                                        <p class="mt-1">{{ $dog->purok }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-xs uppercase">💉 Vaccinations</p>
                                        <p class="mt-1 font-bold text-blue-600">{{ $dog->vaccinations->count() }}</p>
                                    </div>
                                </div>

                                <!-- Vaccination History -->
                                @if($dog->vaccinations->count() > 0)
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <h5 class="text-sm font-bold text-gray-800 mb-3 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                            </svg>
                                            Vaccination Timeline
                                        </h5>
                                        <div class="space-y-2">
                                            @foreach($dog->vaccinations->sortByDesc('vaccination_date') as $vaccination)
                                                <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-blue-200 hover:shadow-md transition">
                                                    <div class="flex items-center space-x-3">
                                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                            <span class="text-xl">💉</span>
                                                        </div>
                                                        <div>
                                                            <p class="font-semibold text-gray-800">{{ $vaccination->vaccineType->name }}</p>
                                                            <p class="text-xs text-gray-500">
                                                                Administered: {{ $vaccination->vaccination_date->format('M d, Y') }}
                                                            </p>
                                                            <p class="text-xs text-gray-400">
                                                                By: {{ $vaccination->healthWorker->full_name }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-xs text-gray-500">Next due</p>
                                                        <p class="font-semibold text-gray-800">
                                                            {{ $vaccination->next_due_date ? $vaccination->next_due_date->format('M d, Y') : 'N/A' }}
                                                        </p>
                                                        @if($vaccination->next_due_date)
                                                            <p class="text-xs {{ $vaccination->next_due_date->isPast() ? 'text-red-600' : 'text-green-600' }}">
                                                                {{ $vaccination->next_due_date->isPast() ? 'Overdue' : $vaccination->next_due_date->diffForHumans() }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                                        <span class="text-4xl">⚠️</span>
                                        <p class="text-sm text-yellow-800 font-medium mt-2">No vaccination records yet</p>
                                        <p class="text-xs text-yellow-600 mt-1">This dog needs to be vaccinated</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-gray-500">
                    <div class="text-6xl mb-3">🐕</div>
                    <p class="text-lg font-medium">No dogs registered</p>
                    <p class="text-sm text-gray-400 mt-1">This owner hasn't registered any dogs yet</p>
                </div>
            @endforelse
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('admin.owners.index') }}" 
               class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to All Owners
            </a>
        </div>
    </div>
</div>
@endsection