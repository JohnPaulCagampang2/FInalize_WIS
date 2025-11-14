{{-- resources/views/owner/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Owner Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <span class="text-3xl">🐕</span>
                        <div class="ml-3">
                            <h1 class="text-xl font-bold text-gray-800">Dog Vaccination System</h1>
                            <span class="text-xs text-purple-600 font-semibold">OWNER PORTAL</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->purok }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Welcome Card -->
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl shadow-lg p-8 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <h2 class="text-3xl font-bold">Welcome back!</h2>
                    </div>
                    <p class="text-purple-100 text-lg">{{ $user->full_name }}</p>
                    <div class="flex items-center space-x-4 mt-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-purple-100">{{ $user->purok }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-purple-100">{{ now()->format('F d, Y') }}</span>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center text-6xl backdrop-blur-sm">
                        👤
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border-2 border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Registered Dogs</p>
                        <h3 class="text-3xl font-bold text-purple-600">{{ $dogs->count() }}<span class="text-lg text-gray-400">/5</span></h3>
                    </div>
                    <div class="text-4xl">🐕</div>
                </div>
                <div class="mt-3">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: {{ ($dogs->count() / 5) * 100 }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-2 border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Vaccinated</p>
                        <h3 class="text-3xl font-bold text-green-600">{{ $dogs->filter(fn($d) => $d->vaccinations->count() > 0)->count() }}</h3>
                    </div>
                    <div class="text-4xl">💉</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-2 border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Due Soon</p>
                        <h3 class="text-3xl font-bold text-yellow-600">
                            {{ $dogs->filter(function($dog) {
                                $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                                return $latest && $latest->next_due_date->isFuture() && $latest->next_due_date->diffInDays() <= 30;
                            })->count() }}
                        </h3>
                    </div>
                    <div class="text-4xl">⏰</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-2 border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Overdue</p>
                        <h3 class="text-3xl font-bold text-red-600">
                            {{ $dogs->filter(function($dog) {
                                $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                                return $latest && $latest->next_due_date->isPast();
                            })->count() }}
                        </h3>
                    </div>
                    <div class="text-4xl">⚠️</div>
                </div>
            </div>
        </div>

        <!-- Dogs Section -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                            <span class="mr-2">🐕</span> My Dogs
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">Manage your registered dogs and their vaccinations</p>
                    </div>
                    
                    @if($dogs->count() < 5)
                        <button onclick="alert('Dog registration feature coming soon! Please contact your health worker to register a new dog.')" 
                           class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-all shadow-md hover:shadow-lg flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add New Dog</span>
                        </button>
                    @else
                        <div class="text-sm text-gray-500 bg-gray-100 px-4 py-2 rounded-lg">
                            <span class="font-semibold">Maximum limit reached</span> (5/5 dogs)
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-6">
                @if($dogs->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($dogs as $dog)
                            <a href="{{ route('owner.dogs.vaccinations', $dog) }}" 
                               class="group block border-2 border-gray-200 rounded-xl p-6 hover:border-purple-400 hover:shadow-xl transition-all duration-200 bg-gradient-to-br from-white to-purple-50/30">
                                
                                <!-- Dog Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center text-2xl shadow-md">
                                            🐕
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-bold text-gray-800 group-hover:text-purple-700 transition-colors">
                                                {{ $dog->dog_name }}
                                            </h4>
                                            <span class="text-xs px-2 py-1 bg-purple-100 text-purple-700 rounded-full font-medium">
                                                {{ $dog->breed }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Dog Info -->
                                <div class="space-y-2.5 text-sm mb-4">
                                    <div class="flex items-center space-x-2 text-gray-700">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span><strong>Born:</strong> {{ date('F', mktime(0, 0, 0, $dog->birth_month, 1)) }} {{ $dog->birth_year }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-gray-700">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span><strong>Age:</strong> 
                                            @php $age = $dog->age; @endphp
                                            {{ $age['years'] }}y {{ $age['months'] }}m
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-gray-700">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span><strong>Location:</strong> {{ $dog->purok }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-gray-700">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <span><strong>Vaccinations:</strong> {{ $dog->vaccinations->count() }}</span>
                                    </div>
                                </div>

                                <!-- Status Footer -->
                                <div class="pt-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-purple-600 group-hover:text-purple-700 flex items-center">
                                            View Details
                                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </span>
                                        
                                        @php
                                            $latestVac = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                                        @endphp
                                        
                                        @if($latestVac)
                                            @if($latestVac->next_due_date->isPast())
                                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full flex items-center space-x-1">
                                                    <span>⚠️</span>
                                                    <span>Overdue</span>
                                                </span>
                                            @elseif($latestVac->next_due_date->diffInDays() <= 30)
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full flex items-center space-x-1">
                                                    <span>⏰</span>
                                                    <span>Due Soon</span>
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full flex items-center space-x-1">
                                                    <span>✅</span>
                                                    <span>Up to Date</span>
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full flex items-center space-x-1">
                                                <span>💉</span>
                                                <span>Not Vaccinated</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-32 h-32 bg-gradient-to-br from-purple-100 to-blue-100 rounded-full flex items-center justify-center text-6xl mx-auto mb-6 shadow-lg">
                            🐕
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">No Dogs Registered Yet</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">Contact your health worker to register your dogs and start tracking their vaccinations and health records.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Card -->
        @if($dogs->count() >= 5)
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-blue-800">Maximum Registration Limit</p>
                        <p class="text-sm text-blue-700 mt-1">You have reached the maximum limit of 5 registered dogs. If you need to register more dogs, please contact your health worker.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection