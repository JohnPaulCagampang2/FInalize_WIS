{{-- resources/views/health-worker/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Health Worker Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🐕</div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dog Vaccination System</h1>
                        <p class="text-sm text-gray-600">Health Worker Dashboard</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ Auth::user()->full_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-8 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Welcome, {{ $user->full_name }}! 👋</h2>
                    <p class="text-blue-100 text-lg mb-1">Assigned to: {{ $user->purok }}</p>
                    <p class="text-blue-200">{{ now()->format('l, F d, Y') }}</p>
                </div>
                <div class="text-8xl opacity-20">👨‍⚕️</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN: Quick Actions -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <span class="mr-2">⚡</span> Quick Actions
                    </h3>
                    
                    <div class="space-y-3">
                        <!-- Add Vaccination -->
                        <a href="{{ route('health-worker.vaccinations.create') }}" class="block group">
                            <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg p-4 hover:shadow-lg transition-all transform hover:scale-105">
                                <div class="flex items-center space-x-3">
                                    <div class="text-3xl">💉</div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-white">Add Vaccination</h4>
                                        <p class="text-sm text-green-100">Record new vaccination</p>
                                    </div>
                                    <svg class="w-5 h-5 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>

                        <!-- Dogs Due for Vaccination -->
                        <a href="{{ route('health-worker.vaccinations.due') }}" class="block group">
                            <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-lg p-4 hover:shadow-lg transition-all transform hover:scale-105">
                                <div class="flex items-center space-x-3">
                                    <div class="text-3xl">⏰</div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-white">Dogs Due</h4>
                                        <p class="text-sm text-orange-100">Pending vaccinations</p>
                                    </div>
                                    <svg class="w-5 h-5 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>

                        <!-- Approve Owners -->
                        <a href="{{ route('health-worker.approvals.owners') }}" class="block group relative">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg p-4 hover:shadow-lg transition-all transform hover:scale-105">
                                <div class="flex items-center space-x-3">
                                    <div class="text-3xl">✅</div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-white">Approve Owners</h4>
                                        <p class="text-sm text-blue-100">Review registrations</p>
                                    </div>
                                    <svg class="w-5 h-5 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                                @php
                                    $pendingOwnersCount = \App\Models\User::where('role', 'owner')
                                        ->where('purok', Auth::user()->purok)
                                        ->where('status', 'pending')
                                        ->count();
                                @endphp
                                @if($pendingOwnersCount > 0)
                                    <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-7 h-7 flex items-center justify-center animate-pulse shadow-lg">
                                        {{ $pendingOwnersCount }}
                                    </div>
                                @endif
                            </div>
                        </a>

                        <!-- View All Records -->
                        <a href="{{ route('health-worker.vaccinations.index') }}" class="block group">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg p-4 hover:shadow-lg transition-all transform hover:scale-105">
                                <div class="flex items-center space-x-3">
                                    <div class="text-3xl">📋</div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-white">View Records</h4>
                                        <p class="text-sm text-purple-100">All vaccination records</p>
                                    </div>
                                    <svg class="w-5 h-5 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Statistics and Recent Dogs -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Dogs in Purok -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 mb-1">Dogs in {{ $user->purok }}</p>
                                <h3 class="text-4xl font-bold text-blue-600">{{ $dogsInPurok }}</h3>
                                <p class="text-xs text-gray-500 mt-1">Total Registered Dogs</p>
                            </div>
                            <div class="text-5xl">🐕</div>
                        </div>
                    </div>

                    <!-- Vaccinated This Month -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 mb-1">Vaccinated This Month</p>
                                <h3 class="text-4xl font-bold text-green-600">{{ $vaccinatedThisMonth }}</h3>
                                <p class="text-xs text-gray-500 mt-1">Vaccination Records</p>
                            </div>
                            <div class="text-5xl">💉</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Dogs Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">🐕 Dogs in {{ $user->purok }}</h3>
                        <a href="{{ route('health-worker.dogs.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center space-x-1">
                            <span>View All</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    <div class="p-6">
                        @php
                            $recentDogs = App\Models\Dog::where('purok', $user->purok)
                                ->with('owner')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                        @endphp

                        @if($recentDogs->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentDogs as $dog)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4 flex-1">
                                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl">
                                                    🐕
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="font-bold text-gray-900 text-lg">{{ $dog->dog_name }}</h4>
                                                    <p class="text-sm text-gray-600">{{ $dog->breed }}</p>
                                                    <div class="flex items-center space-x-4 mt-1">
                                                        <p class="text-xs text-gray-500">
                                                            Owner: {{ $dog->owner->full_name ?? $dog->owner_name }}
                                                        </p>
                                                        <p class="text-xs text-gray-500">
                                                            Age: 
                                                            @php
                                                                $age = $dog->age;
                                                            @endphp
                                                            {{ $age['years'] }}y {{ $age['months'] }}m
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('health-worker.vaccinations.create', ['dog_id' => $dog->id]) }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-sm font-medium whitespace-nowrap ml-4">
                                                Vaccinate →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="text-6xl mb-4">🐕</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">No dogs registered yet</h3>
                                <p class="text-gray-600">Dog owners in {{ $user->purok }} need to register their dogs first</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection