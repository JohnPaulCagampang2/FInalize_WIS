{{-- resources/views/admin/approvals/health-workers.blade.php --}}
@extends('layouts.admin')
@section('title', 'Approve Health Workers')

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
                    <h1 class="text-3xl font-bold text-gray-800">✅ Approve Health Workers</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Review and approve pending health worker registrations</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-lg">
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Statistics Cards - Now Clickable -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Card -->
            <a href="{{ route('admin.approvals.all-health-workers', ['status' => 'pending']) }}" 
               class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl shadow-lg p-6 text-white hover:shadow-xl transition-all transform hover:scale-105 cursor-pointer">
                <p class="text-white/80 text-sm font-semibold uppercase">Pending Approval</p>
                <h3 class="text-5xl font-bold mt-2">{{ $pendingHealthWorkers->count() }}</h3>
                <p class="text-white/70 text-xs mt-2">Awaiting your review</p>
            </a>

            <!-- Approved Card -->
            <a href="{{ route('admin.approvals.all-health-workers', ['status' => 'approved']) }}" 
               class="bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl shadow-lg p-6 text-white hover:shadow-xl transition-all transform hover:scale-105 cursor-pointer">
                <p class="text-white/80 text-sm font-semibold uppercase">Approved</p>
                <h3 class="text-5xl font-bold mt-2">{{ $approvedCount }}</h3>
                <p class="text-white/70 text-xs mt-2">Active health workers</p>
            </a>

            <!-- Rejected Card -->
            <a href="{{ route('admin.approvals.all-health-workers', ['status' => 'rejected']) }}" 
               class="bg-gradient-to-br from-red-400 to-pink-500 rounded-2xl shadow-lg p-6 text-white hover:shadow-xl transition-all transform hover:scale-105 cursor-pointer">
                <p class="text-white/80 text-sm font-semibold uppercase">Rejected</p>
                <h3 class="text-5xl font-bold mt-2">{{ $rejectedCount }}</h3>
                <p class="text-white/70 text-xs mt-2">Denied applications</p>
            </a>
        </div>

        <!-- Quick Links -->
        <div class="mb-6">
            <a href="{{ route('admin.approvals.all-health-workers') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                📋 View All Health Workers
            </a>
        </div>

        <!-- Pending Health Workers Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-yellow-500 to-orange-600 border-b">
                <h3 class="text-xl font-bold text-white">⏳ Pending Health Worker Registrations</h3>
            </div>

            @if($pendingHealthWorkers->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($pendingHealthWorkers as $worker)
                        <div class="p-6 hover:bg-gray-50 transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                            <span class="text-green-600 font-bold text-lg">{{ strtoupper(substr($worker->full_name, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-gray-800">{{ $worker->full_name }}</h4>
                                            <p class="text-sm text-gray-600">@{{ $worker->username }}</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm mb-4">
                                        <div>
                                            <span class="text-gray-500">Assigned Purok:</span>
                                            <p class="font-semibold text-gray-800">{{ $worker->purok }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Registered:</span>
                                            <p class="font-semibold text-gray-800">{{ $worker->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Time Ago:</span>
                                            <p class="font-semibold text-gray-800">{{ $worker->created_at->diffForHumans() }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Status:</span>
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                                ⏳ Pending
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex space-x-3 ml-6">
                                    <!-- Approve Form -->
                                    <form method="POST" action="{{ route('admin.approvals.approve-health-worker', $worker) }}">
                                        @csrf
                                        <button type="submit" 
                                                onclick="return confirm('Approve {{ $worker->full_name }} as Health Worker?')"
                                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold transition flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>

                                    <!-- Reject Button (opens modal) -->
                                    <button type="button" 
                                            onclick="openRejectModal({{ $worker->id }}, '{{ $worker->full_name }}')"
                                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold transition flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Reject
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-12 text-center text-gray-500">
                    <div class="text-6xl mb-3">✅</div>
                    <p class="text-lg font-medium">No pending health worker registrations</p>
                    <p class="text-sm text-gray-400 mt-1">All applications have been reviewed</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Reject Health Worker</h3>
            <p class="text-sm text-gray-600 mb-4">
                You are about to reject <strong id="rejectWorkerName"></strong>. Please provide a reason:
            </p>

            <form id="rejectForm" method="POST">
                @csrf
                <textarea name="rejection_reason" required rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 mb-4"
                          placeholder="Reason for rejection..."></textarea>

                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                        Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRejectModal(workerId, workerName) {
    document.getElementById('rejectWorkerName').textContent = workerName;
    document.getElementById('rejectForm').action = `/admin/approvals/health-workers/${workerId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection