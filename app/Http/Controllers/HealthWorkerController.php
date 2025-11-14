<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\Vaccination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthWorkerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get dogs count in purok
        $dogsInPurok = Dog::where('purok', $user->purok)->count();
        
        // Count vaccinations this month by this health worker
        $vaccinatedThisMonth = Vaccination::where('health_worker_id', $user->id)
            ->whereMonth('vaccination_date', now()->month)
            ->whereYear('vaccination_date', now()->year)
            ->count();

        return view('health-worker.dashboard', compact(
            'user',
            'dogsInPurok',
            'vaccinatedThisMonth'
        ));
    }
}