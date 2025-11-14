{{-- resources/views/admin/health-workers/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Health Workers Management')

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
                    <h1 class="text-3xl font-bold text-gray-800">👨‍⚕️ Health Workers Management</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Manage all health workers across all Puroks</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Clickable Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Workers - Clickable -->
            <a href="{{ route('admin.health-workers.index') }}" 
               class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ !request('filter') ? 'ring-4 ring-green-300' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wide">Total Workers</p>
                        <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $totalHealthWorkers }}</h3>
                    </div>
                    <div class="text-6xl opacity-20">👨‍⚕️</div>
                </div>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    All health workers
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>

            <!-- Active Today - Clickable -->
            <a href="{{ route('admin.health-workers.index', ['filter' => 'active_today']) }}" 
               class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ request('filter') === 'active_today' ? 'ring-4 ring-blue-300' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wide">Active Today</p>
                        <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $activeHealthWorkers }}</h3>
                    </div>
                    <div class="text-6xl opacity-20">✓</div>
                </div>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    Logged in today
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>

            <!-- Puroks Covered - Clickable -->
            <a href="{{ route('admin.health-workers.index', ['filter' => 'by_purok']) }}" 
               class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ request('filter') === 'by_purok' ? 'ring-4 ring-purple-300' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wide">Puroks Covered</p>
                        <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $distribution->count() }}</h3>
                    </div>
                    <div class="text-6xl opacity-20">🏘️</div>
                </div>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    View by purok
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>

            <!-- This Month - Clickable -->
            <a href="{{ route('admin.health-workers.index', ['filter' => 'this_month']) }}" 
               class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer group {{ request('filter') === 'this_month' ? 'ring-4 ring-orange-300' : '' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wide">This Month</p>
                        <h3 class="text-5xl font-bold mt-2 group-hover:scale-110 transition-transform">{{ $thisMonthWorkers }}</h3>
                    </div>
                    <div class="text-6xl opacity-20">📅</div>
                </div>
                <p class="text-white/70 text-xs mt-2 flex items-center">
                    Joined this month
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </p>
            </a>
        </div>

        <!-- Active Filter Indicator -->
        @if(request('filter') || request('search') || request('purok'))
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span class="text-sm font-medium text-blue-800">
                        Active Filters: 
                        @if(request('filter') === 'active_today')
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs ml-2">Active Today</span>
                        @elseif(request('filter') === 'by_purok')
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs ml-2">By Purok</span>
                        @elseif(request('filter') === 'this_month')
                            <span class="px-2 py-1 bg-orange-100 text-orange-800 rounded-full text-xs ml-2">This Month</span>
                        @endif
                        @if(request('search'))
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs ml-2">Search: "{{ request('search') }}"</span>
                        @endif
                        @if(request('purok'))
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs ml-2">{{ request('purok') }}</span>
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.health-workers.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Clear all filters
                </a>
            </div>
        </div>
        @endif

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-2xl shadow-md mb-6">
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">All Health Workers</h3>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Preserve filter if it exists -->
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    
                    <input type="text" name="search" placeholder="Search health workers..." 
                           value="{{ request('search') }}" 
                           class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    
                    <select name="purok" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">All Puroks</option>
                        @foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $p)
                            <option value="{{ $p }}" {{ request('purok') == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Health Workers Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Health Worker</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Assigned Purok</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dogs in Purok</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vaccinations</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($healthWorkers as $worker)
                    <tr class="hover:bg-green-50 transition cursor-pointer group" 
                        onclick="window.location='{{ route('admin.health-workers.show', $worker->id) }}'">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center group-hover:bg-green-200 transition">
                                    <span class="text-green-600 font-bold text-sm">{{ strtoupper(substr($worker->full_name, 0, 1)) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="font-semibold text-gray-900 group-hover:text-green-600 transition">{{ $worker->full_name }}</div>
                                    <div class="text-xs text-gray-500">Health Worker</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $worker->username }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                {{ $worker->purok }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $dogsInPurok = \App\Models\Dog::where('purok', $worker->purok)->count();
                            @endphp
                            <div class="flex items-center">
                                <span class="text-2xl mr-2">🐕</span>
                                <span class="font-bold text-gray-800">{{ $dogsInPurok }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $vaccinations = \App\Models\Vaccination::where('health_worker_id', $worker->id)->count();
                            @endphp
                            <div class="flex items-center">
                                <span class="text-xl mr-2">💉</span>
                                <span class="font-bold {{ $vaccinations > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                    {{ $vaccinations }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $worker->created_at->format('M d, Y') }}
                            <div class="text-xs text-gray-400">{{ $worker->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full flex items-center w-fit">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                Active
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-6xl mb-3">👨‍⚕️</div>
                            <p class="text-lg font-medium">No health workers found</p>
                            <p class="text-sm text-gray-400 mt-1">
                                @if(request('filter') || request('search') || request('purok'))
                                    Try adjusting your filters
                                @else
                                    No health workers have been registered yet
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($healthWorkers->hasPages())
        <div class="mt-6">
            {{ $healthWorkers->appends(request()->query())->links() }}
        </div>
        @endif

        <!-- Distribution Chart (Show when "By Purok" filter is active) -->
        @if(request('filter') === 'by_purok')
        <div class="mt-8 bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">📊 Health Workers Distribution by Purok</h3>
            <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
                @foreach($distribution as $dist)
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-4 text-white text-center">
                    <p class="text-xs text-white/80 font-medium">{{ $dist->purok }}</p>
                    <p class="text-4xl font-bold mt-2">{{ $dist->count }}</p>
                    <p class="text-xs text-white/70 mt-1">Worker{{ $dist->count != 1 ? 's' : '' }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection