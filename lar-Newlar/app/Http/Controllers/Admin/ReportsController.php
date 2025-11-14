<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dog;
use App\Models\Vaccination;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportsController extends Controller
{
   // Coverage Report Page
public function coverage()
{
    $totalDogs = Dog::count();
    $totalVaccinated = Dog::has('vaccinations')->count();
    $overallCoverage = $totalDogs > 0 ? round(($totalVaccinated / $totalDogs) * 100) : 0;

    // Coverage by Purok
    $puroks = [];
    foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $purokName) {
        $totalDogsInPurok = Dog::where('purok', $purokName)->count();
        $vaccinatedInPurok = Dog::where('purok', $purokName)->has('vaccinations')->count();
        
        // Calculate dogs that might be due (based on last vaccination > 11 months ago)
        $dueInPurok = Dog::where('purok', $purokName)
            ->whereHas('vaccinations', function($q) {
                $q->whereDate('vaccination_date', '<=', now()->subMonths(11));
            })
            ->count();
        
        $neverVaccinated = Dog::where('purok', $purokName)->doesntHave('vaccinations')->count();
        
        $coverage = $totalDogsInPurok > 0 ? round(($vaccinatedInPurok / $totalDogsInPurok) * 100) : 0;

        $puroks[] = [
            'name' => $purokName,
            'total_dogs' => $totalDogsInPurok,
            'vaccinated' => $vaccinatedInPurok,
            'due' => $dueInPurok,
            'never_vaccinated' => $neverVaccinated,
            'coverage' => $coverage,
        ];
    }

    // Monthly trend (last 6 months)
    $monthlyTrend = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = now()->subMonths($i);
        $count = Vaccination::whereYear('vaccination_date', $month->year)
            ->whereMonth('vaccination_date', $month->month)
            ->count();
        
        $monthlyTrend[] = [
            'month' => $month->format('M Y'),
            'count' => $count
        ];
    }

    return view('admin.reports.coverage', compact('totalDogs', 'totalVaccinated', 'overallCoverage', 'puroks', 'monthlyTrend'));
}
    // Barangay Comparison Page
    public function comparison()
    {
        $puroks = [];
        
        foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $purokName) {
            $totalDogs = Dog::where('purok', $purokName)->count();
            $vaccinated = Dog::where('purok', $purokName)->has('vaccinations')->count();
            $coverage = $totalDogs > 0 ? round(($vaccinated / $totalDogs) * 100) : 0;
            
            $healthWorkers = User::where('role', 'health_worker')
                ->where('purok', $purokName)
                ->count();
            
            $vaccinationsThisMonth = Vaccination::whereHas('dog', function($q) use ($purokName) {
                $q->where('purok', $purokName);
            })
            ->whereMonth('vaccination_date', now()->month)
            ->whereYear('vaccination_date', now()->year)
            ->count();

            $puroks[] = [
                'name' => $purokName,
                'total_dogs' => $totalDogs,
                'vaccinated' => $vaccinated,
                'coverage' => $coverage,
                'health_workers' => $healthWorkers,
                'vaccinations_this_month' => $vaccinationsThisMonth,
            ];
        }

        // Sort by coverage (highest first)
        usort($puroks, function($a, $b) {
            return $b['coverage'] <=> $a['coverage'];
        });

        return view('admin.reports.comparison', compact('puroks'));
    }

    // Export Data Page
    public function exportPage()
    {
        $totalDogs = Dog::count();
        $totalVaccinations = Vaccination::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalHealthWorkers = User::where('role', 'health_worker')->count();

        return view('admin.reports.export', compact('totalDogs', 'totalVaccinations', 'totalOwners', 'totalHealthWorkers'));
    }

    // Export Dogs to CSV
    public function exportDogs()
    {
        $dogs = Dog::with(['user', 'vaccinations'])->get();

        $csvData = "Dog Name,Breed,Birth Year,Birth Month,Purok,Owner Name,Owner Username,Vaccination Count,Last Vaccination Date\n";

        foreach ($dogs as $dog) {
            $lastVaccination = $dog->vaccinations()->latest('vaccination_date')->first();
            $lastVaccinationDate = $lastVaccination ? $lastVaccination->vaccination_date->format('Y-m-d') : 'Never';

            $csvData .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $dog->dog_name,
                $dog->breed,
                $dog->birth_year,
                $dog->birth_month,
                $dog->purok,
                $dog->user->full_name,
                $dog->user->username,
                $dog->vaccinations->count(),
                $lastVaccinationDate
            );
        }

        $filename = 'dogs_export_' . now()->format('Y-m-d_His') . '.csv';

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // Export Vaccinations to CSV
    public function exportVaccinations()
    {
        $vaccinations = Vaccination::with(['dog.user', 'vaccineType', 'vaccineBatch', 'healthWorker'])->get();

        $csvData = "Vaccination Date,Dog Name,Owner Name,Vaccine Type,Batch Number,Health Worker,Next Due Date,Notes\n";

        foreach ($vaccinations as $vaccination) {
            $csvData .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s\n",
                $vaccination->vaccination_date->format('Y-m-d'),
                $vaccination->dog->dog_name,
                $vaccination->dog->user->full_name,
                $vaccination->vaccineType->name,
                $vaccination->vaccineBatch->batch_number,
                $vaccination->healthWorker->full_name,
                $vaccination->next_vaccination_date ? $vaccination->next_vaccination_date->format('Y-m-d') : 'N/A',
                $vaccination->notes ?? ''
            );
        }

        $filename = 'vaccinations_export_' . now()->format('Y-m-d_His') . '.csv';

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // Export Coverage Report to CSV
    public function exportCoverageReport()
    {
        $csvData = "Purok,Total Dogs,Vaccinated,Never Vaccinated,Coverage %\n";

        foreach(['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'] as $purokName) {
            $totalDogs = Dog::where('purok', $purokName)->count();
            $vaccinated = Dog::where('purok', $purokName)->has('vaccinations')->count();
            $neverVaccinated = Dog::where('purok', $purokName)->doesntHave('vaccinations')->count();
            $coverage = $totalDogs > 0 ? round(($vaccinated / $totalDogs) * 100) : 0;

            $csvData .= sprintf(
                "%s,%s,%s,%s,%s%%\n",
                $purokName,
                $totalDogs,
                $vaccinated,
                $neverVaccinated,
                $coverage
            );
        }

        // Add summary
        $totalDogs = Dog::count();
        $totalVaccinated = Dog::has('vaccinations')->count();
        $totalNeverVaccinated = Dog::doesntHave('vaccinations')->count();
        $overallCoverage = $totalDogs > 0 ? round(($totalVaccinated / $totalDogs) * 100) : 0;

        $csvData .= "\nOVERALL SUMMARY\n";
        $csvData .= sprintf(
            "Total,%s,%s,%s,%s%%\n",
            $totalDogs,
            $totalVaccinated,
            $totalNeverVaccinated,
            $overallCoverage
        );

        $filename = 'coverage_report_' . now()->format('Y-m-d_His') . '.csv';

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}