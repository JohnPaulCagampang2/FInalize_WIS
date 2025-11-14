{{-- resources/views/admin/reports/export.blade.php --}}
@extends('layouts.admin')
@section('title', 'Export Data')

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
                    <h1 class="text-3xl font-bold text-gray-800">📥 Export Data</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Download system data in CSV format</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Statistics Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="text-4xl font-bold mb-2">{{ $totalDogs }}</div>
                <p class="text-white/90 text-sm font-medium">Total Dogs</p>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="text-4xl font-bold mb-2">{{ $totalVaccinations }}</div>
                <p class="text-white/90 text-sm font-medium">Total Vaccinations</p>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="text-4xl font-bold mb-2">{{ $totalOwners }}</div>
                <p class="text-white/90 text-sm font-medium">Dog Owners</p>
            </div>
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="text-4xl font-bold mb-2">{{ $totalHealthWorkers }}</div>
                <p class="text-white/90 text-sm font-medium">Health Workers</p>
            </div>
        </div>

        <!-- Export Options -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Dogs Export -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="p-6">
                    <div class="flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                        <span class="text-3xl">🐕</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Dogs Database</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Export complete list of registered dogs with owner information and vaccination history.
                    </p>
                    <div class="space-y-2 text-xs text-gray-500 mb-6">
                        <p>✓ Dog name, breed, age</p>
                        <p>✓ Owner details</p>
                        <p>✓ Vaccination count</p>
                        <p>✓ Last vaccination date</p>
                    </div>
                    <a href="{{ route('admin.reports.export-dogs') }}" 
                       class="block w-full text-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download CSV
                    </a>
                </div>
            </div>

            <!-- Vaccinations Export -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="p-6">
                    <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                        <span class="text-3xl">💉</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Vaccinations</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Export detailed vaccination records with dog info, vaccine types, and health worker details.
                    </p>
                    <div class="space-y-2 text-xs text-gray-500 mb-6">
                        <p>✓ Vaccination dates</p>
                        <p>✓ Vaccine types & batches</p>
                        <p>✓ Health worker name</p>
                        <p>✓ Next due dates</p>
                    </div>
                    <a href="{{ route('admin.reports.export-vaccinations') }}" 
                       class="block w-full text-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download CSV
                    </a>
                </div>
            </div>

            <!-- Coverage Report Export -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="p-6">
                    <div class="flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
                        <span class="text-3xl">📊</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Coverage Report</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Export vaccination coverage summary by Purok with statistics and percentages.
                    </p>
                    <div class="space-y-2 text-xs text-gray-500 mb-6">
                        <p>✓ Coverage by Purok</p>
                        <p>✓ Total vs Vaccinated</p>
                        <p>✓ Coverage percentages</p>
                        <p>✓ Summary statistics</p>
                    </div>
                    <a href="{{ route('admin.reports.export-coverage') }}" 
                       class="block w-full text-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download CSV
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-blue-800 mb-1">Export Information</h3>
                    <div class="text-sm text-blue-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>All exports are in CSV format for easy import to Excel or Google Sheets</li>
                            <li>Files are generated in real-time with the latest data</li>
                            <li>Filenames include date and time for easy organization</li>
                            <li>All dates are in YYYY-MM-DD format for consistency</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection