{{-- resources/views/admin/dogs/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'All Registered Dogs')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-800">🐕 All Registered Dogs</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Manage all dogs in the system</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Clickable Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Dogs Card - Clickable (Shows All) -->
            <a href="{{ route('admin.dogs.index') }}" 
               class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ !request('status') ? 'ring-4 ring-purple-300' : '' }}">
                <p class="text-white/80 text-sm font-medium uppercase tracking-wide">Total Dogs</p>
                <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $totalDogs }}</h3>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    Click to view all dogs
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>

            <!-- Vaccinated Dogs Card - Clickable -->
            <a href="{{ route('admin.dogs.index', ['status' => 'vaccinated']) }}" 
               class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ request('status') === 'vaccinated' ? 'ring-4 ring-green-300' : '' }}">
                <p class="text-white/80 text-sm font-medium uppercase tracking-wide">✓ Vaccinated</p>
                <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $vaccinatedDogs }}</h3>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    Click to view vaccinated dogs
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>

            <!-- Not Vaccinated Dogs Card - Clickable -->
            <a href="{{ route('admin.dogs.index', ['status' => 'not_vaccinated']) }}" 
               class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ request('status') === 'not_vaccinated' ? 'ring-4 ring-red-300' : '' }}">
                <p class="text-white/80 text-sm font-medium uppercase tracking-wide">✗ Not Vaccinated</p>
                <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $notVaccinatedDogs }}</h3>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    Click to view unvaccinated dogs
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>
        </div>

        <!-- Active Filter Indicator -->
        @if(request('status') || request('search') || request('purok'))
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span class="text-sm font-medium text-blue-800">
                        Active Filters: 
                        @if(request('status') === 'vaccinated')
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs ml-2">Vaccinated Only</span>
                        @elseif(request('status') === 'not_vaccinated')
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs ml-2">Not Vaccinated Only</span>
                        @endif
                        @if(request('search'))
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs ml-2">Search: "{{ request('search') }}"</span>
                        @endif
                        @if(request('purok'))
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs ml-2">{{ request('purok') }}</span>
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.dogs.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Clear all filters
                </a>
            </div>
        </div>
        @endif

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Preserve status filter if it exists -->
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                
                <input type="text" name="search" placeholder="Search dog or owner..." 
                       value="{{ request('search') }}" 
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                
                <select name="purok" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Puroks</option>
                    @foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $p)
                        <option value="{{ $p }}" {{ request('purok') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
                
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Status</option>
                    <option value="vaccinated" {{ request('status') == 'vaccinated' ? 'selected' : '' }}>Vaccinated</option>
                    <option value="not_vaccinated" {{ request('status') == 'not_vaccinated' ? 'selected' : '' }}>Not Vaccinated</option>
                </select>
                
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Apply Filters
                </button>
            </form>
        </div>

        <!-- Results Summary -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <p class="text-sm text-gray-600">
                Showing <span class="font-bold text-gray-800">{{ $dogs->count() }}</span> of 
                <span class="font-bold text-gray-800">{{ $dogs->total() }}</span> dogs
                @if(request('status') === 'vaccinated')
                    <span class="text-green-600 font-medium">(Vaccinated only)</span>
                @elseif(request('status') === 'not_vaccinated')
                    <span class="text-red-600 font-medium">(Not vaccinated only)</span>
                @endif
            </p>
        </div>

        <!-- Dogs Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dog</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Breed</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Purok</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vaccinations</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($dogs as $dog)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                    <span class="text-2xl">🐕</span>
                                </div>
                                <div class="ml-4">
                                    <div class="font-semibold text-gray-900">{{ $dog->dog_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $dog->owner ? $dog->owner->full_name : $dog->owner_name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $dog->breed }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                {{ $dog->purok }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="font-bold {{ $dog->vaccinations_count > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $dog->vaccinations_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($dog->vaccinations_count > 0)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full flex items-center w-fit">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Vaccinated
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full flex items-center w-fit">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    Not Vaccinated
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-6xl mb-3">🐕</div>
                            <p class="text-lg font-medium">No dogs found</p>
                            <p class="text-sm text-gray-400 mt-1">
                                @if(request('status') || request('search') || request('purok'))
                                    Try adjusting your filters
                                @else
                                    No dogs have been registered yet
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($dogs->hasPages())
        <div class="mt-6">
            {{ $dogs->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection