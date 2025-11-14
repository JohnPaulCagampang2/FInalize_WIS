{{-- resources/views/admin/reports/coverage.blade.php --}}
@extends('layouts.admin')
@section('title', 'Coverage Report')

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
                    <h1 class="text-3xl font-bold text-gray-800">📊 Coverage Report</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Vaccination coverage analysis by Purok</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.reports.export-coverage') }}" 
                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Overall Summary -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white mb-8">
            <h3 class="text-2xl font-bold mb-4">🏥 Overall Coverage Summary</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $totalDogs }}</div>
                    <p class="text-sm text-white/80 mt-1">Total Dogs</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $totalVaccinated }}</div>
                    <p class="text-sm text-white/80 mt-1">Vaccinated Dogs</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold">{{ $overallCoverage }}%</div>
                    <p class="text-sm text-white/80 mt-1">Overall Coverage</p>
                </div>
            </div>
        </div>

        <!-- Coverage by Purok -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">📍 Coverage by Purok</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Purok</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Dogs</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vaccinated</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Due Soon</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Never Vaccinated</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Coverage</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Progress</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($puroks as $purok)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ $purok['name'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $purok['total_dogs'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    {{ $purok['vaccinated'] }} dogs
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                    {{ $purok['due'] }} dogs
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                                    {{ $purok['never_vaccinated'] }} dogs
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold
                                    @if($purok['coverage'] >= 80) text-green-600
                                    @elseif($purok['coverage'] >= 50) text-yellow-600
                                    @else text-red-600
                                    @endif">
                                    {{ $purok['coverage'] }}%
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-32">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="h-2 rounded-full
                                            @if($purok['coverage'] >= 80) bg-green-500
                                            @elseif($purok['coverage'] >= 50) bg-yellow-500
                                            @else bg-red-500
                                            @endif"
                                            style="width: {{ $purok['coverage'] }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Monthly Trend Chart -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📈 Vaccination Trend (Last 6 Months)</h3>
            <div class="h-64">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('trendChart').getContext('2d');
const trendChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyTrend, 'month')) !!},
        datasets: [{
            label: 'Vaccinations',
            data: {!! json_encode(array_column($monthlyTrend, 'count')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true,
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>
@endsection