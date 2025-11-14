<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        $totalBarangays = 7;
        $totalHealthWorkers = User::where('role', 'health_worker')->count();
        $totalDogs = Dog::count();
        $totalOwners = User::where('role', 'owner')->count();
        
        $recentHealthWorkers = User::where('role', 'health_worker')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarangays',
            'totalHealthWorkers',
            'totalDogs',
            'totalOwners',
            'recentHealthWorkers'
        ));
    }

    /**
     * Display all puroks with dogs and vaccination coverage
     */
    public function puroks()
    {
        // Get all dogs with their owners and vaccination counts
        $dogs = Dog::with(['owner', 'vaccinations'])
            ->withCount('vaccinations')
            ->get();
        
        // Overall statistics
        $totalDogs = $dogs->count();
        $totalVaccinated = $dogs->filter(function($dog) {
            return $dog->vaccinations_count > 0;
        })->count();
        $overallCoverage = $totalDogs > 0 ? round(($totalVaccinated / $totalDogs) * 100, 1) : 0;
        
        return view('admin.puroks.index', compact('dogs', 'totalDogs', 'totalVaccinated', 'overallCoverage'));
    }

    /**
     * Display all health workers with search and filter
     */
    public function healthWorkers()
    {
        $search = request('search');
        $purok = request('purok');
        $filter = request('filter');
        
        // Query health workers
        $query = User::where('role', 'health_worker');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }
        
        if ($purok) {
            $query->where('purok', $purok);
        }
        
        // Apply special filters
        if ($filter === 'active_today') {
            $query->where('updated_at', '>=', now()->startOfDay());
        } elseif ($filter === 'this_month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }
        
        $healthWorkers = $query->orderBy('full_name')
            ->paginate(15)
            ->appends(request()->query());
        
        // Statistics
        $totalHealthWorkers = User::where('role', 'health_worker')->count();
        $activeHealthWorkers = User::where('role', 'health_worker')
            ->where('updated_at', '>=', now()->startOfDay())
            ->count();
        $thisMonthWorkers = User::where('role', 'health_worker')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
        
        // Distribution by purok
        $distribution = User::where('role', 'health_worker')
            ->select('purok', DB::raw('count(*) as count'))
            ->groupBy('purok')
            ->orderBy('purok')
            ->get();
        
        return view('admin.health-workers.index', compact(
            'healthWorkers',
            'totalHealthWorkers',
            'activeHealthWorkers',
            'thisMonthWorkers',
            'distribution'
        ));
    }
    
    /**
     * Show individual health worker details
     */
    public function showHealthWorker($id)
    {
        $healthWorker = User::where('role', 'health_worker')->findOrFail($id);
        
        // Get vaccinations administered by this health worker
        $totalVaccinations = \App\Models\Vaccination::where('health_worker_id', $id)->count();
        $recentVaccinations = \App\Models\Vaccination::where('health_worker_id', $id)
            ->with(['dog.owner', 'vaccineType'])
            ->orderBy('vaccination_date', 'desc')
            ->take(10)
            ->get();
        
        // Get dogs in their purok
        $dogsInPurok = \App\Models\Dog::where('purok', $healthWorker->purok)->count();
        $vaccinatedDogs = \App\Models\Dog::where('purok', $healthWorker->purok)
            ->has('vaccinations')
            ->count();
        
        $coverageRate = $dogsInPurok > 0 ? round(($vaccinatedDogs / $dogsInPurok) * 100) : 0;
        
        return view('admin.health-workers.show', compact(
            'healthWorker',
            'totalVaccinations',
            'recentVaccinations',
            'dogsInPurok',
            'vaccinatedDogs',
            'coverageRate'
        ));
    }

    /**
     * Display all dogs with search and filter
     */
    public function dogs()
    {
        $search = request('search');
        $purok = request('purok');
        $status = request('status');
        
        // Query dogs with their owners and vaccination counts
        $query = Dog::with(['owner', 'vaccinations']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('dog_name', 'like', "%{$search}%")
                  ->orWhere('breed', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhereHas('owner', function($ownerQuery) use ($search) {
                      $ownerQuery->where('full_name', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($purok) {
            $query->where('purok', $purok);
        }
        
        if ($status == 'vaccinated') {
            $query->has('vaccinations');
        } elseif ($status == 'not_vaccinated') {
            $query->doesntHave('vaccinations');
        }
        
        $dogs = $query->withCount('vaccinations')
            ->orderBy('dog_name')
            ->paginate(15)
            ->appends(request()->query()); // Preserve query parameters in pagination
        
        // Statistics (always show total counts, not filtered)
        $totalDogs = Dog::count();
        $vaccinatedDogs = Dog::has('vaccinations')->count();
        $notVaccinatedDogs = $totalDogs - $vaccinatedDogs;
        
        return view('admin.dogs.index', compact(
            'dogs',
            'totalDogs',
            'vaccinatedDogs',
            'notVaccinatedDogs'
        ));
    }

    /**
     * Display all dog owners with search and filter
     */
    // Update this method in app/Http/Controllers/AdminController.php

public function owners()
{
    $search = request('search');
    $purok = request('purok');
    $hasDogs = request('has_dogs'); // NEW FILTER
    
    // Query owners (users with role 'owner')
    $query = User::where('role', 'owner')
        ->with('dogs.vaccinations')
        ->withCount('dogs');
    
    // Search filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%");
        });
    }
    
    // Purok filter
    if ($purok) {
        $query->where('purok', $purok);
    }
    
    // Has dogs filter - NEW!
    if ($hasDogs === 'yes') {
        $query->has('dogs'); // Only owners with at least 1 dog
    }
    
    $owners = $query->orderBy('full_name')->paginate(15);
    
    // Preserve query parameters in pagination
    $owners->appends(request()->query());
    
    // Statistics
    $totalOwners = User::where('role', 'owner')->count();
    $ownersWithDogs = User::where('role', 'owner')
        ->has('dogs')
        ->count();
    
    return view('admin.owners.index', compact(
        'owners',
        'totalOwners',
        'ownersWithDogs'
    ));
}
    /**
     * Show individual owner details with all their dogs and vaccinations
     */
    public function showOwner($id)
    {
        $owner = User::where('role', 'owner')
            ->with(['dogs.vaccinations.vaccineType', 'dogs.vaccinations.healthWorker'])
            ->findOrFail($id);
        
        $dogs = $owner->dogs;
        
        return view('admin.owners.show', compact('owner', 'dogs'));
    }
}