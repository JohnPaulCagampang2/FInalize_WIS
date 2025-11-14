{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Dog Vaccination System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-green {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }
        
        .gradient-purple {
            background: linear-gradient(135deg, #9f7aea 0%, #805ad5 100%);
        }
        
        .gradient-orange {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-xl flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white text-2xl">🐕</span>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800 text-lg">Dog Vaxx</h2>
                        <p class="text-xs text-gray-500">Admin Portal</p>
                    </div>
                </div>
            </div>

<!-- Add this in the Navigation section after Dashboard -->

<nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
    <a href="{{ route('admin.dashboard') }}" 
       class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="font-medium">Dashboard</span>
    </a>

    <!-- NEW: Approvals Section -->
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Approvals</p>
        
        <a href="{{ route('admin.approvals.health-workers') }}" 
           class="flex items-center justify-between px-4 py-3 rounded-xl {{ request()->routeIs('admin.approvals.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <div class="flex items-center space-x-3">
                <span class="text-xl">✅</span>
                <span class="font-medium">Health Workers</span>
            </div>
            @php
                $pendingHWCount = \App\Models\User::where('role', 'health_worker')->where('status', 'pending')->count();
            @endphp
            @if($pendingHWCount > 0)
                <span class="px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-full">
                    {{ $pendingHWCount }}
                </span>
            @endif
        </a>
    </div>

    <!-- Management Section -->
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Management</p>
        
        <a href="{{ route('admin.vaccine-types.index') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.vaccine-types.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <span class="text-xl">💉</span>
            <span class="font-medium">Vaccine Types</span>
        </a>

        <a href="{{ route('admin.vaccine-batches.index') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.vaccine-batches.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <span class="text-xl">📦</span>
            <span class="font-medium">Vaccine Batches</span>
        </a>

        <a href="{{ route('admin.dogs.index') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dogs.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <span class="text-xl">🐕</span>
            <span class="font-medium">All Dogs</span>
        </a>
    </div>

    <!-- Reports Section -->
    <div class="pt-4">
        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Reports</p>
        
        <a href="{{ route('admin.reports.coverage') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.reports.coverage') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="font-medium">Coverage Report</span>
        </a>
        
        <a href="{{ route('admin.reports.comparison') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.reports.comparison') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
            </svg>
            <span class="font-medium">Barangay Comparison</span>
        </a>
        
        <a href="{{ route('admin.reports.export') }}" 
           class="flex items-center space-x-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.reports.export') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-100' }} transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span class="font-medium">Export Data</span>
        </a>
    </div>
</nav>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">{{ substr(Auth::user()->full_name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->full_name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>