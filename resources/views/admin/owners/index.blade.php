{{-- resources/views/admin/owners/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'All Dog Owners')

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
                    <h1 class="text-3xl font-bold text-gray-800">👥 All Dog Owners</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">View all registered dog owners</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Statistics Cards - CLICKABLE -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Total Owners Card - CLICKABLE -->
            <a href="{{ route('admin.owners.index') }}" 
               class="block bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl shadow-lg p-8 text-white hover:shadow-xl transform hover:scale-105 transition-all duration-300 {{ !request('has_dogs') ? 'ring-4 ring-orange-300 ring-opacity-50' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-semibold uppercase tracking-wide mb-2">Total Owners</p>
                        <p class="text-6xl font-bold mb-2">{{ $totalOwners }}</p>
                        <p class="text-orange-100 text-sm">All registered owners</p>
                    </div>
                    <div class="text-6xl opacity-30">👥</div>
                </div>
                @if(!request('has_dogs'))
                <div class="mt-4 pt-4 border-t border-white/20">
                    <p class="text-xs text-white font-medium">✓ Currently showing all owners</p>
                </div>
                @else
                <div class="mt-4 pt-4 border-t border-white/20">
                    <p class="text-xs text-white/80">Click to show all owners</p>
                </div>
                @endif
            </a>

            <!-- With Dogs Card - CLICKABLE -->
            <a href="{{ route('admin.owners.index', ['has_dogs' => 'yes']) }}" 
               class="block bg-gradient-to-br from-green-400 to-green-600 rounded-2xl shadow-lg p-8 text-white hover:shadow-xl transform hover:scale-105 transition-all duration-300 {{ request('has_dogs') == 'yes' ? 'ring-4 ring-green-300 ring-opacity-50' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-semibold uppercase tracking-wide mb-2">With Dogs</p>
                        <p class="text-6xl font-bold mb-2">{{ $ownersWithDogs }}</p>
                        <p class="text-green-100 text-sm">Owners with registered dogs</p>
                    </div>
                    <div class="text-6xl opacity-30">🐕</div>
                </div>
                @if(request('has_dogs') == 'yes')
                <div class="mt-4 pt-4 border-t border-white/20">
                    <p class="text-xs text-white font-medium">✓ Currently showing owners with dogs</p>
                </div>
                @else
                <div class="mt-4 pt-4 border-t border-white/20">
                    <p class="text-xs text-white/80">Click to filter owners with dogs</p>
                </div>
                @endif
            </a>
        </div>

        <!-- Active Filter Banner -->
        @if(request()->hasAny(['search', 'purok', 'has_dogs']))
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded-lg flex items-center justify-between">
            <div>
                <p class="text-sm text-blue-700 font-medium">
                    🔍 Active Filters: 
                    @if(request('search'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 rounded ml-2">
                            Search: "{{ request('search') }}"
                        </span>
                    @endif
                    @if(request('purok'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 rounded ml-2">
                            Purok: {{ request('purok') }}
                        </span>
                    @endif
                    @if(request('has_dogs') == 'yes')
                        <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 rounded ml-2">
                            With Dogs Only
                        </span>
                    @endif
                </p>
            </div>
            <a href="{{ route('admin.owners.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Clear all filters ✕
            </a>
        </div>
        @endif

        <!-- Search and Filters -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Preserve has_dogs filter -->
                @if(request('has_dogs'))
                    <input type="hidden" name="has_dogs" value="{{ request('has_dogs') }}">
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search owner</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Name or username..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Purok</label>
                    <select name="purok" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Puroks</option>
                        @foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $purok)
                            <option value="{{ $purok }}" {{ request('purok') == $purok ? 'selected' : '' }}>
                                {{ $purok }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Summary -->
        <div class="mb-4 text-sm text-gray-600">
            Showing <strong>{{ $owners->count() }}</strong> of <strong>{{ $owners->total() }}</strong> owners
            @if(request('has_dogs') == 'yes')
                <span class="text-green-600 font-medium">(with dogs only)</span>
            @endif
        </div>

        <!-- Owners Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($owners as $owner)
                <a href="{{ route('admin.owners.show', $owner->id) }}" 
                   class="block bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:scale-105 group">
                    <!-- Owner Card Header -->
                    <div class="bg-gradient-to-br from-{{ ['orange', 'pink', 'purple', 'blue', 'green', 'yellow', 'red'][($loop->index) % 7] }}-400 to-{{ ['orange', 'pink', 'purple', 'blue', 'green', 'yellow', 'red'][($loop->index) % 7] }}-600 p-6 text-white relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-3xl font-bold">
                                {{ strtoupper(substr($owner->full_name, 0, 1)) }}
                            </div>
                            <div class="text-right">
                                <div class="text-3xl font-bold">{{ $owner->dogs_count }}</div>
                                <div class="text-xs opacity-80">Dog{{ $owner->dogs_count != 1 ? 's' : '' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Owner Card Body -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">
                            {{ $owner->full_name }}
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ $owner->username }}
                            </span>
                        </p>

                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                {{ $owner->purok }}
                            </span>
                            @if($owner->dogs_count > 0)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                    ✓ Has Dogs
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-sm font-semibold rounded-full">
                                    No Dogs
                                </span>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500 mb-2">
                                @php
                                    $vaccinations = 0;
                                    foreach($owner->dogs as $dog) {
                                        $vaccinations += $dog->vaccinations->count();
                                    }
                                @endphp
                                <strong>Total Vaccinations:</strong> {{ $vaccinations }}
                            </div>
                            <p class="text-sm text-gray-500">
                                Joined: {{ $owner->created_at->format('M d, Y') }}
                            </p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between text-blue-600 group-hover:text-blue-700">
                            <span class="text-sm font-medium">View Details</span>
                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-16 text-gray-500">
                    <div class="text-7xl mb-4">👥</div>
                    <p class="text-xl font-medium mb-2">No owners found</p>
                    <p class="text-sm text-gray-400">
                        @if(request()->hasAny(['search', 'purok', 'has_dogs']))
                            Try adjusting your filters
                        @else
                            No owners registered yet
                        @endif
                    </p>
                    @if(request()->hasAny(['search', 'purok', 'has_dogs']))
                        <a href="{{ route('admin.owners.index') }}" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Clear Filters
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($owners->hasPages())
        <div class="mt-8">
            {{ $owners->links() }}
        </div>
        @endif
    </div>
</div>
@endsection