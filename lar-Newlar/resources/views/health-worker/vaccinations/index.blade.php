{{-- resources/views/health-worker/vaccinations/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Vaccination Records')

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
                    <h1 class="text-2xl font-bold text-gray-800">📋 Vaccination Records</h1>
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
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Today</p>
                <p class="text-2xl font-bold text-green-600">
                    {{ $vaccinations->where('vaccination_date', today())->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">This Week</p>
                <p class="text-2xl font-bold text-blue-600">
                    {{ $vaccinations->where('vaccination_date', '>=', now()->startOfWeek())->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">This Month</p>
                <p class="text-2xl font-bold text-purple-600">
                    {{ $vaccinations->where('vaccination_date', '>=', now()->startOfMonth())->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-600">Total</p>
                <p class="text-2xl font-bold text-orange-600">
                    {{ $vaccinations->total() }}
                </p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Dog name or owner..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vaccine Type</label>
                        <select name="vaccine_type_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">All Types</option>
                            @foreach($vaccineTypes as $type)
                                <option value="{{ $type->id }}" {{ request('vaccine_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <div class="flex justify-between">
                    <a href="{{ route('health-worker.vaccinations.index') }}" 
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

        <!-- Vaccinations Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dog</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vaccine</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Next Due</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($vaccinations as $vaccination)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $vaccination->vaccination_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-2xl mr-2">🐕</span>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $vaccination->dog->dog_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $vaccination->dog->breed }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $vaccination->dog->owner->full_name ?? $vaccination->dog->owner_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $vaccination->vaccineType->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $vaccination->vaccineBatch->batch_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($vaccination->next_due_date->isPast())
                                <span class="text-red-600 font-medium">{{ $vaccination->next_due_date->format('M d, Y') }}</span>
                            @elseif($vaccination->next_due_date->diffInDays() <= 30)
                                <span class="text-orange-600 font-medium">{{ $vaccination->next_due_date->format('M d, Y') }}</span>
                            @else
                                <span class="text-gray-600">{{ $vaccination->next_due_date->format('M d, Y') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex space-x-2">
                                <a href="{{ route('health-worker.vaccinations.show', $vaccination) }}" 
                                   class="text-blue-600 hover:text-blue-900">
                                    View
                                </a>
                                @if($vaccination->created_at->diffInHours(now()) <= 24)
                                    <a href="{{ route('health-worker.vaccinations.edit', $vaccination) }}" 
                                       class="text-green-600 hover:text-green-900">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('health-worker.vaccinations.destroy', $vaccination) }}" 
                                          onsubmit="return confirm('Delete this vaccination record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-5xl mb-3">💉</div>
                            <p class="text-lg font-medium">No vaccination records found</p>
                            <p class="text-sm mt-1">Start by adding your first vaccination</p>
                            <a href="{{ route('health-worker.vaccinations.create') }}" 
                               class="inline-block mt-4 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                Add Vaccination
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($vaccinations->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $vaccinations->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection