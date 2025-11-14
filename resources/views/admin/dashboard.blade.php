{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Welcome back, {{ Auth::user()->full_name }}! 👋</h1>
                <p class="text-gray-600 mt-1">Here's what's happening with your vaccination program today.</p>
                <p class="text-sm text-gray-500 mt-1">{{ now()->format('l, F d, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Barangay Rato Card - Clickable -->
            <a href="{{ route('admin.puroks.index') }}" class="group stat-card">
                <div class="gradient-blue rounded-2xl shadow-lg p-6 text-white h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wide">Barangay Rato</div>
                        <div class="bg-white/20 rounded-full p-2 group-hover:bg-white/30 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <h3 class="text-5xl font-bold mb-2">{{ $totalBarangays }}</h3>
                            <p class="text-white/90 text-sm font-medium">Total Coverage Areas</p>
                            <p class="text-white/70 text-xs mt-1">7 Puroks</p>
                        </div>
                        <div class="text-6xl opacity-20 group-hover:opacity-30 transition">🏘️</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <p class="text-xs text-white/80 group-hover:text-white transition flex items-center">
                            <span>View all Puroks with dogs & owners</span>
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </p>
                    </div>
                </div>
            </a>

            <!-- Health Workers Card - Clickable -->
            <a href="{{ route('admin.health-workers.index') }}" class="group stat-card">
                <div class="gradient-green rounded-2xl shadow-lg p-6 text-white h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wide">Health Workers</div>
                        <div class="bg-white/20 rounded-full p-2 group-hover:bg-white/30 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <h3 class="text-5xl font-bold mb-2">{{ $totalHealthWorkers }}</h3>
                            <p class="text-white/90 text-sm font-medium">Active Staff Members</p>
                            <p class="text-white/70 text-xs mt-1">Across all Puroks</p>
                        </div>
                        <div class="text-6xl opacity-20 group-hover:opacity-30 transition">👨‍⚕️</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <p class="text-xs text-white/80 group-hover:text-white transition flex items-center">
                            <span>View all health workers</span>
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </p>
                    </div>
                </div>
            </a>

            <!-- Registered Dogs Card - Clickable -->
            <a href="{{ route('admin.dogs.index') }}" class="group stat-card">
                <div class="gradient-purple rounded-2xl shadow-lg p-6 text-white h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wide">Registered Dogs</div>
                        <div class="bg-white/20 rounded-full p-2 group-hover:bg-white/30 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <h3 class="text-5xl font-bold mb-2">{{ $totalDogs }}</h3>
                            <p class="text-white/90 text-sm font-medium">In Database</p>
                            <p class="text-white/70 text-xs mt-1">System-wide</p>
                        </div>
                        <div class="text-6xl opacity-20 group-hover:opacity-30 transition">🐕</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <p class="text-xs text-white/80 group-hover:text-white transition flex items-center">
                            <span>View all registered dogs</span>
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </p>
                    </div>
                </div>
            </a>

            <!-- Dog Owners Card - Clickable -->
            <a href="{{ route('admin.owners.index') }}" class="group stat-card">
                <div class="gradient-orange rounded-2xl shadow-lg p-6 text-white h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-white/80 text-sm font-semibold uppercase tracking-wide">Dog Owners</div>
                        <div class="bg-white/20 rounded-full p-2 group-hover:bg-white/30 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <h3 class="text-5xl font-bold mb-2">{{ $totalOwners }}</h3>
                            <p class="text-white/90 text-sm font-medium">Registered Users</p>
                            <p class="text-white/70 text-xs mt-1">Active accounts</p>
                        </div>
                        <div class="text-6xl opacity-20 group-hover:opacity-30 transition">👥</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <p class="text-xs text-white/80 group-hover:text-white transition flex items-center">
                            <span>View all dog owners</span>
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Quick Insights -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Vaccination Progress -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">📊</span> Vaccination Progress
                </h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Overall Coverage</span>
                            <span class="font-semibold text-gray-800">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">This Month</span>
                            <span class="font-semibold text-gray-800">45%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-2 rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">⚡</span> Recent Activity
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <span class="text-green-600 text-xs">✓</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">New dog registered</p>
                            <p class="text-xs text-gray-500">2 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 text-xs">💉</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">Vaccination completed</p>
                            <p class="text-xs text-gray-500">15 minutes ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">🎯</span> System Status
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Database</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Online</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">API Status</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Active</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Last Backup</span>
                        <span class="text-xs text-gray-500">2 hours ago</span>
                    </div>
                </div>
            </div>
        </div>

      <!-- Recent Health Workers Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <span class="mr-2">👨‍⚕️</span> Recent Health Workers
                </h3>
                <a href="{{ route('admin.health-workers.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    View All →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Assigned Purok</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Registered</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentHealthWorkers as $worker)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold">{{ strtoupper(substr($worker->full_name, 0, 1)) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $worker->full_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $worker->username }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $worker->purok }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $worker->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-5xl mb-3">👨‍⚕️</div>
                                <p class="text-sm font-medium">No health workers registered yet</p>
                                <p class="text-xs text-gray-400 mt-1">Health workers will appear here once registered</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection