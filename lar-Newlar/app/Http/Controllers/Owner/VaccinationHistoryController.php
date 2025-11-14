<?php

// app/Http/Controllers/Owner/VaccinationHistoryController.php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Dog;
use App\Models\Vaccination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VaccinationHistoryController extends Controller
{
    /**
     * Display vaccination history for a specific dog
     */
    public function show(Dog $dog)
    {
        // Ensure the dog belongs to the authenticated owner
        if ($dog->owner_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this dog\'s records.');
        }

        // Load vaccinations with related data
        $dog->load([
            'vaccinations' => function($query) {
                $query->with(['vaccineType', 'vaccineBatch', 'healthWorker'])
                      ->orderBy('vaccination_date', 'desc');
            }
        ]);

        // Get latest vaccination for status
        $latestVaccination = $dog->vaccinations->first();
        
        // Determine status
        $status = 'never_vaccinated';
        if ($latestVaccination) {
            if ($latestVaccination->is_overdue) {
                $status = 'overdue';
            } elseif ($latestVaccination->is_due_soon) {
                $status = 'due_soon';
            } else {
                $status = 'up_to_date';
            }
        }

        return view('owner.vaccinations.show', compact('dog', 'latestVaccination', 'status'));
    }

    /**
     * Download vaccination certificate
     */
    public function downloadCertificate(Vaccination $vaccination)
    {
        // Ensure the vaccination belongs to owner's dog
        if ($vaccination->dog->owner_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this certificate.');
        }

        // TODO: Implement PDF certificate generation
        // For now, return a simple response
        return back()->with('info', 'Certificate download feature coming soon!');
        
        // Future implementation:
        // return response()->download($vaccination->certificate_path);
    }
}