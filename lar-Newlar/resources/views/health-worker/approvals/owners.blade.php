{{-- resources/views/health-worker/approvals/owners.blade.php --}}
@extends('layouts.app')
@section('title', 'Approve Dog Owners')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('health-worker.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">✅ Approve Dog Owners</h1>
                        <p class="text-sm text-gray-600">{{ $user->purok }}</p>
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

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="?filter=pending" class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('filter') == 'pending' ? 'border-orange-500 ring-2 ring-orange-200' : 'border-gray-200' }} hover:shadow-lg transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Pending Approvals</p>
                        <h3 class="text-3xl font-bold text-orange-600">{{ $pendingOwners->count() }}</h3>
                    </div>
                    <div class="text-4xl">⏳</div>
                </div>
            </a>

            <a href="?filter=approved" class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('filter') == 'approved' ? 'border-green-500 ring-2 ring-green-200' : 'border-gray-200' }} hover:shadow-lg transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Approved Owners</p>
                        <h3 class="text-3xl font-bold text-green-600">{{ $approvedCount }}</h3>
                    </div>
                    <div class="text-4xl">✅</div>
                </div>
            </a>

            <a href="?filter=rejected" class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('filter') == 'rejected' ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-200' }} hover:shadow-lg transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Rejected Owners</p>
                        <h3 class="text-3xl font-bold text-red-600">{{ $rejectedCount }}</h3>
                    </div>
                    <div class="text-4xl">❌</div>
                </div>
            </a>
        </div>

        <!-- Clear Filter Button -->
        @if(request('filter'))
            <div class="mb-4">
                <a href="{{ route('health-worker.approvals.owners') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Clear Filter
                </a>
            </div>
        @endif

        <!-- Owners List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">
                    @if(request('filter') == 'pending')
                        Pending Owner Registrations
                    @elseif(request('filter') == 'approved')
                        Approved Owners
                    @elseif(request('filter') == 'rejected')
                        Rejected Owners
                    @else
                        Pending Owner Registrations
                    @endif
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    @if(request('filter') == 'approved')
                        Viewing approved dog owners in {{ $user->purok }}
                    @elseif(request('filter') == 'rejected')
                        Viewing rejected dog owners in {{ $user->purok }}
                    @else
                        Review and approve dog owners in {{ $user->purok }}
                    @endif
                </p>
            </div>

            <div class="p-6">
                @php
                    $displayOwners = $pendingOwners;
                    
                    if(request('filter') == 'approved') {
                        $displayOwners = App\Models\User::where('role', 'owner')
                            ->where('purok', $user->purok)
                            ->where('status', 'approved')
                            ->latest()
                            ->get();
                    } elseif(request('filter') == 'rejected') {
                        $displayOwners = App\Models\User::where('role', 'owner')
                            ->where('purok', $user->purok)
                            ->where('status', 'rejected')
                            ->latest()
                            ->get();
                    }
                @endphp

                @if($displayOwners->count() > 0)
                    <div class="space-y-4">
                        @foreach($displayOwners as $owner)
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl font-bold">
                                                {{ strtoupper(substr($owner->full_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900">{{ $owner->full_name }}</h3>
                                                <p class="text-sm text-gray-600">{{ $owner->email }}</p>
                                            </div>
                                            @if(request('filter') == 'approved')
                                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Approved</span>
                                            @elseif(request('filter') == 'rejected')
                                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Rejected</span>
                                            @endif
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <p class="text-sm text-gray-600">📍 Address</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $owner->address }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">📱 Contact</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $owner->contact_number }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">🏘️ Purok</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $owner->purok }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">📅 Registered</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $owner->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if(request('filter') != 'approved' && request('filter') != 'rejected')
                                        <div class="flex flex-col space-y-2 ml-4">
                                            <form method="POST" action="{{ route('health-worker.approvals.owners.approve', $owner) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-medium flex items-center space-x-2">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    <span>Approve</span>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('health-worker.approvals.owners.reject', $owner) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium flex items-center space-x-2" onclick="return confirm('Are you sure you want to reject this owner?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    <span>Reject</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="text-6xl mb-4">
                            @if(request('filter') == 'approved')
                                ✅
                            @elseif(request('filter') == 'rejected')
                                ❌
                            @else
                                ✅
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            @if(request('filter') == 'approved')
                                No Approved Owners
                            @elseif(request('filter') == 'rejected')
                                No Rejected Owners
                            @else
                                All Clear!
                            @endif
                        </h3>
                        <p class="text-gray-600">
                            @if(request('filter') == 'approved')
                                No approved owners found in this purok.
                            @elseif(request('filter') == 'rejected')
                                No rejected owners found in this purok.
                            @else
                                No pending owner approvals at this time.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection