{{-- resources/views/owner/vaccinations/show.blade.php --}}
@extends('layouts.app')
@section('title', $dog->dog_name . ' - Vaccination History')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('owner.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">🐕 {{ $dog->dog_name }}'s Vaccination History</h1>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Dog Profile Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center">
                    <div class="text-6xl mr-6">🐕</div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $dog->dog_name }}</h2>
                        <div class="mt-2 grid grid-cols-2 gap-x-8 gap-y-2 text-sm text-gray-600">
                            <div><strong>Breed:</strong> {{ $dog->breed }}</div>
                            <div><strong>Owner:</strong> {{ $dog->owner->full_name ?? $dog->owner_name }}</div>
                            <div><strong>Age:</strong> 
                                @php $age = $dog->age; @endphp
                                {{ $age['years'] }} year(s) {{ $age['months'] }} month(s)
                            </div>
                            <div><strong>Location:</strong> {{ $dog->purok }}</div>
                            <div><strong>Born:</strong> {{ date('F', mktime(0, 0, 0, $dog->birth_month, 1)) }} {{ $dog->birth_year }}</div>
                            <div><strong>Total Vaccinations:</strong> {{ $dog->vaccinations->count() }}</div>
                        </div>
                    </div>
                </div>

                <!-- Vaccination Status Badge -->
                <div class="text-center">
                    @if($status == 'up_to_date')
                        <span class="inline-block px-4 py-2 bg-green-100 text-green-800 rounded-full font-semibold text-sm">
                            ✅ Up to Date
                        </span>
                    @elseif($status == 'due_soon')
                        <span class="inline-block px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full font-semibold text-sm">
                            ⚠️ Due Soon
                        </span>
                    @elseif($status == 'overdue')
                        <span class="inline-block px-4 py-2 bg-red-100 text-red-800 rounded-full font-semibold text-sm">
                            ❌ Overdue
                        </span>
                    @else
                        <span class="inline-block px-4 py-2 bg-gray-100 text-gray-800 rounded-full font-semibold text-sm">
                            ➖ Never Vaccinated
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Next Vaccination Due -->
        @if($latestVaccination)
            <div class="bg-white rounded-lg shadow-md p-6 mb-8 border-l-4 
                @if($latestVaccination->is_overdue) border-red-500
                @elseif($latestVaccination->is_due_soon) border-yellow-500
                @else border-green-500 @endif">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">
                            @if($latestVaccination->is_overdue)
                                ⚠️ Vaccination Overdue!
                            @elseif($latestVaccination->is_due_soon)
                                ⏰ Next Vaccination Coming Up
                            @else
                                ✅ Next Vaccination Scheduled
                            @endif
                        </h3>
                        <p class="text-gray-600">
                            <strong>{{ $latestVaccination->vaccineType->name }}</strong> vaccination is 
                            @if($latestVaccination->is_overdue)
                                <span class="text-red-600 font-semibold">overdue by {{ abs($latestVaccination->days_until_due) }} days</span>
                            @elseif($latestVaccination->is_due_soon)
                                <span class="text-yellow-600 font-semibold">due in {{ $latestVaccination->days_until_due }} days</span>
                            @else
                                <span class="text-green-600 font-semibold">due in {{ $latestVaccination->days_until_due }} days</span>
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Due Date: {{ $latestVaccination->next_due_date->format('F d, Y') }}
                        </p>
                    </div>
                    @if($latestVaccination->is_overdue || $latestVaccination->is_due_soon)
                        <div class="text-right">
                            <p class="text-sm text-gray-600 mb-2">Contact your barangay health worker</p>
                            <span class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold">
                                Schedule Now
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Vaccination Timeline -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <span class="mr-2">📋</span> Vaccination History
            </h3>

            @if($dog->vaccinations->count() > 0)
                <div class="space-y-6">
                    @foreach($dog->vaccinations as $vaccination)
                        <div class="relative pl-8 pb-6 border-l-2 border-gray-300 last:border-0 last:pb-0">
                            <!-- Timeline Dot -->
                            <div class="absolute left-0 top-0 -ml-2 w-4 h-4 rounded-full bg-blue-500 border-4 border-white"></div>
                            
                            <!-- Vaccination Card -->
                            <div class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h4 class="font-bold text-lg text-gray-800 flex items-center">
                                            <span class="mr-2">💉</span>
                                            {{ $vaccination->vaccineType->name }}
                                        </h4>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $vaccination->vaccination_date->format('F d, Y') }}
                                            <span class="text-gray-400">•</span>
                                            {{ $vaccination->vaccination_date->diffForHumans() }}
                                        </p>
                                    </div>
                                    
                                    @if($vaccination->certificate)
                                        <a href="{{ route('owner.vaccinations.certificate.download', $vaccination) }}" 
                                           class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                                            📄 Download Certificate
                                        </a>
                                    @endif
                                </div>

                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">Batch Number:</span>
                                        <p class="font-medium text-gray-800">{{ $vaccination->vaccineBatch->batch_number }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Health Worker:</span>
                                        <p class="font-medium text-gray-800">{{ $vaccination->healthWorker->full_name }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Next Due Date:</span>
                                        <p class="font-medium 
                                            @if($vaccination->next_due_date->isPast()) text-red-600
                                            @elseif($vaccination->next_due_date->diffInDays() <= 30) text-yellow-600
                                            @else text-green-600 @endif">
                                            {{ $vaccination->next_due_date->format('F d, Y') }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Status:</span>
                                        <p class="font-medium">
                                            @if($vaccination->next_due_date->isFuture())
                                                <span class="text-green-600">✅ Valid</span>
                                            @else
                                                <span class="text-red-600">⚠️ Needs Booster</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                @if($vaccination->notes)
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <span class="text-xs text-gray-500 uppercase">Notes:</span>
                                        <p class="text-sm text-gray-700 mt-1">{{ $vaccination->notes }}</p>
                                    </div>
                                @endif

                                @if($vaccination->photo_path)
                                    <div class="mt-3">
                                        <img src="{{ asset('storage/' . $vaccination->photo_path) }}" 
                                             alt="Vaccination photo" 
                                             class="max-w-xs rounded-lg border border-gray-300">
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">💉</div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">No Vaccination Records Yet</h4>
                    <p class="text-gray-600">{{ $dog->dog_name }} hasn't been vaccinated yet.</p>
                    <p class="text-sm text-gray-500 mt-2">Please visit your barangay health worker to get your dog vaccinated.</p>
                </div>
            @endif
        </div>

        <!-- Summary Statistics -->
        @if($dog->vaccinations->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-sm text-gray-600">Total Vaccinations</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $dog->vaccinations->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-sm text-gray-600">Last Vaccination</p>
                    <p class="text-lg font-bold text-green-600">
                        {{ $latestVaccination->vaccination_date->format('M d, Y') }}
                    </p>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-sm text-gray-600">Vaccine Types Received</p>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ $dog->vaccinations->pluck('vaccine_type_id')->unique()->count() }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection