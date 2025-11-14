{{-- resources/views/health-worker/dogs/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Dogs in My Purok')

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
                    <h1 class="text-2xl font-bold text-gray-800">🐕 Dogs in {{ Auth::user()->purok }}</h1>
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
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Total Dogs</p>
                <p class="text-3xl font-bold text-blue-600">{{ $dogs->total() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Up to Date</p>
                <p class="text-3xl font-bold text-green-600">
                    {{ $dogs->where('vaccination_status', 'up_to_date')->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Due Soon</p>
                <p class="text-3xl font-bold text-yellow-600">
                    {{ $dogs->where('vaccination_status', 'due_soon')->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Overdue</p>
                <p class="text-3xl font-bold text-red-600">
                    {{ $dogs->where('vaccination_status', 'overdue')->count() + $dogs->where('vaccination_status', 'never_vaccinated')->count() }}
                </p>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Dog name, owner name, or breed..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vaccination Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">All Status</option>
                            <option value="up_to_date" {{ request('status') == 'up_to_date' ? 'selected' : '' }}>Up to Date</option>
                            <option value="due_soon" {{ request('status') == 'due_soon' ? 'selected' : '' }}>Due Soon</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="never_vaccinated" {{ request('status') == 'never_vaccinated' ? 'selected' : '' }}>Never Vaccinated</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between">
                    <a href="{{ route('health-worker.dogs.index') }}" 
                       class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Clear Filters
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Dogs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($dogs as $dog)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <!-- Dog Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <span class="text-3xl mr-3">🐕</span>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">{{ $dog->dog_name }}</h3>
                                <p class="text-sm text-gray-600">{{ $dog->breed }}</p>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        @php
                            $status = $dog->vaccination_status;
                        @endphp
                        @if($status == 'up_to_date')
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                ✅ Current
                            </span>
                        @elseif($status == 'due_soon')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                ⚠️ Due Soon
                            </span>
                        @elseif($status == 'overdue')
                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                                ❌ Overdue
                            </span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">
                                ➖ Not Vaccinated
                            </span>
                        @endif
                    </div>

                    <!-- Dog Details -->
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <p><strong>Owner:</strong> {{ $dog->owner->full_name ?? $dog->owner_name }}</p>
                        <p><strong>Age:</strong> 
                            @php $age = $dog->age; @endphp
                            {{ $age['years'] }}y {{ $age['months'] }}m
                        </p>
                        <p><strong>Vaccinations:</strong> {{ $dog->vaccinations->count() }}</p>
                        
                        @php
                            $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
                        @endphp
                        
                        @if($latest)
                            <p><strong>Last Vaccinated:</strong> {{ $latest->vaccination_date->format('M d, Y') }}</p>
                            <p><strong>Next Due:</strong> 
                                <span class="@if($latest->next_due_date->isPast()) text-red-600 font-semibold
                                             @elseif($latest->next_due_date->diffInDays() <= 30) text-yellow-600 font-semibold
                                             @else text-green-600 @endif">
                                    {{ $latest->next_due_date->format('M d, Y') }}
                                </span>
                            </p>
                        @else
                            <p class="text-red-600 font-medium">⚠️ Never vaccinated</p>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 border-t border-gray-200 space-y-2">
                        <a href="{{ route('health-worker.vaccinations.create', ['dog_id' => $dog->id]) }}" 
                           class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold transition">
                            💉 Vaccinate Now
                        </a>
                        @if($dog->vaccinations->count() > 0)
                            <button onclick="showHistory({{ $dog->id }})" 
                                    class="block w-full text-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 font-medium transition">
                                📋 View History
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <div class="text-6xl mb-4">🐕</div>
                    <p class="text-lg font-medium">No dogs found</p>
                    <p class="text-sm mt-1">Try adjusting your search filters</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($dogs->hasPages())
            <div class="mt-6">
                {{ $dogs->links() }}
            </div>
        @endif
    </div>
</div>

<!-- History Modal (Simple version - can be enhanced) -->
<div id="historyModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Vaccination History</h3>
            <button onclick="closeHistory()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div id="historyContent" class="text-gray-600">
            Loading...
        </div>
    </div>
</div>

<script>
function showHistory(dogId) {
    document.getElementById('historyModal').classList.remove('hidden');
    // In production, fetch via AJAX
    document.getElementById('historyContent').innerHTML = '<p>Vaccination history for dog #' + dogId + '</p>';
}

function closeHistory() {
    document.getElementById('historyModal').classList.add('hidden');
}
</script>
@endsection