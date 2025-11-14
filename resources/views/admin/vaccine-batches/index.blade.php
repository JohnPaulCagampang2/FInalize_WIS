{{-- resources/views/admin/vaccine-batches/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Manage Vaccine Batches')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">📦 Manage Vaccine Batches</h1>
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Vaccine Inventory</h2>
                    <p class="text-sm text-gray-600 mt-1">Track vaccine batches across all puroks</p>
                </div>
                <a href="{{ route('admin.vaccine-batches.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Batch
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Vaccine Type</label>
                    <select name="vaccine_type_id" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">All Types</option>
                        @foreach($vaccineTypes as $type)
                            <option value="{{ $type->id }}" {{ request('vaccine_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purok</label>
                    <select name="purok" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">All Puroks</option>
                        @foreach($puroks as $purok)
                            <option value="{{ $purok }}" {{ request('purok') == $purok ? 'selected' : '' }}>
                                {{ $purok }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock (≤10)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Batches Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch Info</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vaccine Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Purok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiry</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($batches as $batch)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $batch->batch_number }}</div>
                            <div class="text-sm text-gray-500">{{ $batch->manufacturer }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $batch->vaccineType->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $batch->purok }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="font-medium">{{ $batch->quantity_remaining }}/{{ $batch->quantity_received }}</span>
                                        <span class="text-gray-500">{{ round($batch->usage_percentage) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" 
                                             style="width: {{ $batch->usage_percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($batch->is_expired)
                                <span class="text-red-600 font-medium">{{ $batch->expiry_date->format('M d, Y') }}</span>
                            @elseif($batch->days_until_expiry <= 30)
                                <span class="text-orange-600 font-medium">{{ $batch->expiry_date->format('M d, Y') }}</span>
                            @else
                                <span class="text-gray-600">{{ $batch->expiry_date->format('M d, Y') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($batch->is_expired)
                                <span class="px-2 text-xs font-semibold rounded-full bg-red-100 text-red-800">Expired</span>
                            @elseif($batch->quantity_remaining == 0)
                                <span class="px-2 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Out of Stock</span>
                            @elseif($batch->quantity_remaining <= 10)
                                <span class="px-2 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">Low Stock</span>
                            @elseif($batch->is_active)
                                <span class="px-2 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.vaccine-batches.show', $batch) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                <a href="{{ route('admin.vaccine-batches.edit', $batch) }}" class="text-green-600 hover:text-green-900">Edit</a>
                                @if($batch->is_active)
                                    <a href="{{ route('admin.vaccine-batches.deactivate', $batch) }}" 
                                       class="text-orange-600 hover:text-orange-900"
                                       onclick="return confirm('Deactivate this batch?')">
                                        Deactivate
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-5xl mb-3">📦</div>
                            <p class="text-lg font-medium">No vaccine batches found</p>
                            <a href="{{ route('admin.vaccine-batches.create') }}" 
                               class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Add First Batch
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($batches->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $batches->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
