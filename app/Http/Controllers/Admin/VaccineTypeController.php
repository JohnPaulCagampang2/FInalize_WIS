<?php

// app/Http/Controllers/Admin/VaccineTypeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VaccineType;
use Illuminate\Http\Request;

class VaccineTypeController extends Controller
{
    /**
     * Display a listing of vaccine types.
     */
    public function index()
    {
        $vaccineTypes = VaccineType::withCount('vaccinations')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.vaccine-types.index', compact('vaccineTypes'));
    }

    /**
     * Show the form for creating a new vaccine type.
     */
    public function create()
    {
        return view('admin.vaccine-types.create');
    }

    /**
     * Store a newly created vaccine type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vaccine_types,name',
            'description' => 'nullable|string',
            'recommended_interval_months' => 'required|integer|min:1|max:60',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        VaccineType::create($validated);

        return redirect()->route('admin.vaccine-types.index')
            ->with('success', 'Vaccine type created successfully!');
    }

    /**
     * Display the specified vaccine type.
     */
    public function show(VaccineType $vaccineType)
    {
        $vaccineType->load(['batches', 'vaccinations' => function($query) {
            $query->latest()->take(10);
        }]);

        return view('admin.vaccine-types.show', compact('vaccineType'));
    }

    /**
     * Show the form for editing the vaccine type.
     */
    public function edit(VaccineType $vaccineType)
    {
        return view('admin.vaccine-types.edit', compact('vaccineType'));
    }

    /**
     * Update the specified vaccine type.
     */
    public function update(Request $request, VaccineType $vaccineType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vaccine_types,name,' . $vaccineType->id,
            'description' => 'nullable|string',
            'recommended_interval_months' => 'required|integer|min:1|max:60',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $vaccineType->update($validated);

        return redirect()->route('admin.vaccine-types.index')
            ->with('success', 'Vaccine type updated successfully!');
    }

    /**
     * Remove the specified vaccine type.
     */
    public function destroy(VaccineType $vaccineType)
    {
        // Check if vaccine type has vaccinations
        if ($vaccineType->vaccinations()->count() > 0) {
            return redirect()->route('admin.vaccine-types.index')
                ->with('error', 'Cannot delete vaccine type with existing vaccination records. Deactivate it instead.');
        }

        $vaccineType->delete();

        return redirect()->route('admin.vaccine-types.index')
            ->with('success', 'Vaccine type deleted successfully!');
    }
}