{{-- resources/views/health-worker/dogs/due.blade.php --}}
@extends('layouts.app')
@section('title', 'Dogs Due for Vaccination')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('health-worker.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">⏰ Dogs Due for Vaccination</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ Auth::user()->full_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Alert Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-red-600 font-medium uppercase">Overdue</p>
                        <p class="text-3xl font-bold text-red-700 mt-1">
                            {{ $dogs->where('vaccination_status', 'overdue')->count() }}
                        </p>
                    </div>
                    <span class="text-4xl">❌</span>
                </div>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-yellow-600 font-medium uppercase">Due Soon (30 days)</p>
                        <p class="text-3xl font-bold text-yellow-700 mt-1">
                            {{ $dogs->where('vaccination_status', 'due_soon')->count() }}
                        </p>
                    </div>
                    <span class="text-4xl">⚠️</span>
                </div>
            </div>

            <div class="bg-gray-50 border-l-4 border-gray-500 rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium uppercase">Never Vaccinated</p>
                        <p class="text-3xl font-bold text-gray-700 mt-1">
                            {{ $dogs->where('vaccination_status', 'never_vaccinated')->count() }}
                        </p>
                    </div>
                    <span class="text-4xl">➖</span>
                </div>
            </div>
        </div>

        @if($dogs->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <div class="text-6xl mb-4">🎉</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Great Job!</h3>
                <p class="text-gray-600">All dogs in {{ Auth::user()->purok }} are up to date with their vaccinations.</p>
                <a href="{{ route('health-worker.dashboard') }}" 
                   class="inline-block mt-4 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Back to Dashboard
                </a>
            </div>
        @else
            <!-- Overdue Dogs -->
            @php
                $overdueDogs = $dogs->where('vaccination_status', 'overdue');
            @endphp
            @if($overdueDogs->count() > 0)
                <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
                    <div class="bg-red-50 px-6 py-4 border-b border-red-100">
                        <h3 class="text-lg font-bold text-red-800 flex items-center">
                            <span class="mr-2">❌</span> Overdue Vaccinations ({{ $overdueDogs->count() }})
                        </h3>
                        <p class="text-sm text-red-600 mt-1">These dogs need immediate attention</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($overdueDogs as $dog)
                                @include('health-worker.dogs._dog-card', ['dog' => $dog, 'urgency' => 'overdue'])
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Due Soon Dogs -->
            @php
                $dueSoonDogs = $dogs->where('vaccination_status', 'due_soon');
            @endphp
            @if($dueSoonDogs->count() > 0)
                <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
                    <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-100">
                        <h3 class="text-lg font-bold text-yellow-800 flex items-center">
                            <span class="mr-2">⚠️</span> Due Within 30 Days ({{ $dueSoonDogs->count() }})
                        </h3>
                        <p class="text-sm text-yellow-600 mt-1">Schedule these dogs soon</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($dueSoonDogs as $dog)
                                @include('health-worker.dogs._dog-card', ['dog' => $dog, 'urgency' => 'due_soon'])
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Never Vaccinated Dogs -->
            @php
                $neverVaccinatedDogs = $dogs->where('vaccination_status', 'never_vaccinated');
            @endphp
            @if($neverVaccinatedDogs->count() > 0)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <span class="mr-2">➖</span> Never Vaccinated ({{ $neverVaccinatedDogs->count() }})
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">These dogs have no vaccination records</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($neverVaccinatedDogs as $dog)
                                @include('health-worker.dogs._dog-card', ['dog' => $dog, 'urgency' => 'never'])
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection


