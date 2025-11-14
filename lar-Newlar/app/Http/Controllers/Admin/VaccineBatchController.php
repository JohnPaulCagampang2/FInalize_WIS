<?php

// app/Http/Controllers/Admin/VaccineBatchController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VaccineBatch;
use App\Models\VaccineType;
use Illuminate\Http\Request;

class VaccineBatchController extends Controller
{
    /**
     * Display a listing of vaccine batches.
     */
    public function index(Request $request)
    {
        $query = VaccineBatch::with('vaccineType');

        // Filter by vaccine type
        if ($request->has('vaccine_type_id') && $request->vaccine_type_id) {
            $query->where('vaccine_type_id', $request->vaccine_type_id);
        }

        // Filter by purok
        if ($request->has('purok') && $request->purok) {
            $query->where('purok', $request->purok);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'expired') {
                $query->where('expiry_date', '<=', now());
            } elseif ($request->status === 'low_stock') {
                $query->where('quantity_remaining', '<=', 10);
            }
        }

        $batches = $query->orderBy('created_at', 'desc')->paginate(20);
        $vaccineTypes = VaccineType::active()->get();
        
        $puroks = ['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'];

        return view('admin.vaccine-batches.index', compact('batches', 'vaccineTypes', 'puroks'));
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create()
    {
        $vaccineTypes = VaccineType::active()->get();
        $puroks = ['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'];

        return view('admin.vaccine-batches.create', compact('vaccineTypes', 'puroks'));
    }

    /**
     * Store a newly created batch.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vaccine_type_id' => 'required|exists:vaccine_types,id',
            'batch_number' => 'required|string|max:255|unique:vaccine_batches,batch_number',
            'manufacturer' => 'required|string|max:255',
            'expiry_date' => 'required|date|after:today',
            'quantity_received' => 'required|integer|min:1',
            'purok' => 'required|string',
            'received_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $validated['quantity_remaining'] = $validated['quantity_received'];
        $validated['is_active'] = true;

        VaccineBatch::create($validated);

        return redirect()->route('admin.vaccine-batches.index')
            ->with('success', 'Vaccine batch added successfully!');
    }

    /**
     * Display the specified batch.
     */
    public function show(VaccineBatch $vaccineBatch)
    {
        $vaccineBatch->load(['vaccineType', 'vaccinations.dog', 'vaccinations.healthWorker']);

        return view('admin.vaccine-batches.show', compact('vaccineBatch'));
    }

    /**
     * Show the form for editing the batch.
     */
    public function edit(VaccineBatch $vaccineBatch)
    {
        $vaccineTypes = VaccineType::active()->get();
        $puroks = ['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'];

        return view('admin.vaccine-batches.edit', compact('vaccineBatch', 'vaccineTypes', 'puroks'));
    }

    /**
     * Update the specified batch.
     */
    public function update(Request $request, VaccineBatch $vaccineBatch)
    {
        $validated = $request->validate([
            'vaccine_type_id' => 'required|exists:vaccine_types,id',
            'batch_number' => 'required|string|max:255|unique:vaccine_batches,batch_number,' . $vaccineBatch->id,
            'manufacturer' => 'required|string|max:255',
            'expiry_date' => 'required|date',
            'quantity_received' => 'required|integer|min:1',
            'purok' => 'required|string',
            'received_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $vaccineBatch->update($validated);

        return redirect()->route('admin.vaccine-batches.index')
            ->with('success', 'Vaccine batch updated successfully!');
    }

    /**
     * Deactivate the specified batch.
     */
    public function deactivate(VaccineBatch $vaccineBatch)
    {
        $vaccineBatch->update(['is_active' => false]);

        return redirect()->route('admin.vaccine-batches.index')
            ->with('success', 'Vaccine batch deactivated successfully!');
    }

    /**
     * Remove the specified batch.
     */
    public function destroy(VaccineBatch $vaccineBatch)
    {
        // Check if batch has been used
        if ($vaccineBatch->vaccinations()->count() > 0) {
            return redirect()->route('admin.vaccine-batches.index')
                ->with('error', 'Cannot delete batch with vaccination records. Deactivate it instead.');
        }

        $vaccineBatch->delete();

        return redirect()->route('admin.vaccine-batches.index')
            ->with('success', 'Vaccine batch deleted successfully!');
    }
}