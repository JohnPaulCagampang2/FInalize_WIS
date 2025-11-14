{{-- resources/views/admin/reports/comparison.blade.php --}}
@extends('layouts.admin')
@section('title', 'Barangay Comparison')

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
                    <h1 class="text-3xl font-bold text-gray-800">🏆 Barangay Comparison</h1>
                </div>
                <p class="text-gray-600 mt-1 ml-9">Compare performance across all Puroks</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-8">
        <!-- Top Performers -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @foreach($puroks as $index => $purok)
                @if($index < 3)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="relative h-32
                        @if($index == 0) bg-gradient-to-br from-yellow-400 to-orange-500
                        @elseif($index == 1) bg-gradient-to-br from-gray-300 to-gray-400
                        @else bg-gradient-to-br from-orange-300 to-orange-400
                        @endif">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="text-5xl font-bold mb-2">
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @else 🥉
                                    @endif
                                </div>
                                <div class="text-xl font-bold">
                                    @if($index == 0) 1st Place
                                    @elseif($index == 1) 2nd Place
                                    @else 3rd Place
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $purok['name'] }}</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Coverage</span>
                                <span class="font-bold text-green-600">{{ $purok['coverage'] }}%</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Vaccinated</span>
                                <span class="font-semibold text-gray-800">{{ $purok['vaccinated'] }}/{{ $purok['total_dogs'] }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">This Month</span>
                                <span class="font-semibold text-gray-800">{{ $purok['vaccinations_this_month'] }} vaccinations</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <!-- Comparison Chart -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📊 Coverage Comparison</h3>
            <div class="h-80">
                <canvas id="comparisonChart"></canvas>
            </div>
        </div>

        <!-- Detailed Comparison Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">📋 Detailed Comparison</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Purok</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Coverage</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Dogs</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vaccinated</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Health Workers</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">This Month</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($puroks as $index => $purok)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-2xl mr-2">
                                        @if($index == 0) 🥇
                                        @elseif($index == 1) 🥈
                                        @elseif($index == 2) 🥉
                                        @else
                                            <span class="text-sm font-semibold text-gray-600">{{ $index + 1 }}</span>
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ $purok['name'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="text-sm font-bold mr-2
                                        @if($purok['coverage'] >= 80) text-green-600
                                        @elseif($purok['coverage'] >= 50) text-yellow-600
                                        @else text-red-600
                                        @endif">
                                        {{ $purok['coverage'] }}%
                                    </div>
                                    <div class="w-20 bg-gray-200 rounded-full h-2">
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $purok['total_dogs'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    {{ $purok['vaccinated'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                    {{ $purok['health_workers'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $purok['vaccinations_this_month'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($purok['coverage'] >= 80)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                        ⭐ Excellent
                                    </span>
                                @elseif($purok['coverage'] >= 50)
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                        ⚠️ Good
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                                        ❗ Needs Attention
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('comparisonChart').getContext('2d');
const comparisonChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($puroks, 'name')) !!},
        datasets: [
            {
                label: 'Coverage %',
                data: {!! json_encode(array_column($puroks, 'coverage')) !!},
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 2,
                yAxisID: 'y',
            },
            {
                label: 'Total Dogs',
                data: {!! json_encode(array_column($puroks, 'total_dogs')) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 2,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Coverage %'
                },
                max: 100
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Total Dogs'
                },
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});
</script>
@endsection