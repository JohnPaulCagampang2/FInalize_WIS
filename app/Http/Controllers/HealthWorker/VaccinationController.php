<?php

// app/Http/Controllers/HealthWorker/VaccinationController.php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Controller;
use App\Models\Vaccination;
use App\Models\Dog;
use App\Models\VaccineType;
use App\Models\VaccineBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VaccinationController extends Controller
{
    /**
     * Display a listing of vaccinations.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Vaccination::with(['dog.owner', 'vaccineType', 'vaccineBatch'])
            ->where('health_worker_id', $user->id);

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('vaccination_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('vaccination_date', '<=', $request->date_to);
        }

        // Filter by vaccine type
        if ($request->has('vaccine_type_id') && $request->vaccine_type_id) {
            $query->where('vaccine_type_id', $request->vaccine_type_id);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('dog', function($q) use ($search) {
                $q->where('dog_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        $vaccinations = $query->orderBy('vaccination_date', 'desc')->paginate(20);
        $vaccineTypes = VaccineType::active()->get();

        return view('health-worker.vaccinations.index', compact('vaccinations', 'vaccineTypes'));
    }

    /**
     * Show the form for creating a new vaccination.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $vaccineTypes = VaccineType::active()->get();
        
        // Get dogs in health worker's purok
        $dogs = Dog::where('purok', $user->purok)
            ->with(['owner', 'vaccinations' => function($query) {
                $query->latest()->take(1);
            }])
            ->orderBy('dog_name')
            ->get();

        // Pre-select dog if coming from quick action
        $selectedDog = null;
        if ($request->has('dog_id')) {
            $selectedDog = Dog::find($request->dog_id);
        }

        return view('health-worker.vaccinations.create', compact('vaccineTypes', 'dogs', 'selectedDog'));
    }

    /**
     * Store a newly created vaccination.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'dog_id' => 'required|exists:dogs,id',
            'vaccine_type_id' => 'required|exists:vaccine_types,id',
            'vaccine_batch_id' => 'required|exists:vaccine_batches,id',
            'vaccination_date' => 'required|date|before_or_equal:today',
            'next_due_date' => 'required|date|after:vaccination_date',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048', // 2MB max
            'generate_certificate' => 'boolean',
            'add_another' => 'boolean',
        ]);

        // Check if dog is in health worker's purok
        $dog = Dog::findOrFail($validated['dog_id']);
        if ($dog->purok !== $user->purok) {
            return back()->withErrors(['dog_id' => 'You can only vaccinate dogs in your assigned purok.']);
        }

        // Check batch availability
        $batch = VaccineBatch::findOrFail($validated['vaccine_batch_id']);
        if ($batch->quantity_remaining < 1) {
            return back()->withErrors(['vaccine_batch_id' => 'This vaccine batch is out of stock.']);
        }
        if ($batch->is_expired) {
            return back()->withErrors(['vaccine_batch_id' => 'This vaccine batch has expired.']);
        }

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('vaccinations/' . $dog->id, 'public');
        }

        // Generate visit group ID if this is first vaccine of the day
        $visitGroupId = $request->session()->get('current_visit_group_id');
        if (!$visitGroupId || !$request->add_another) {
            $visitGroupId = Str::uuid();
            $request->session()->put('current_visit_group_id', $visitGroupId);
        }

        // Create vaccination record
        $vaccination = Vaccination::create([
            'dog_id' => $validated['dog_id'],
            'health_worker_id' => $user->id,
            'vaccine_type_id' => $validated['vaccine_type_id'],
            'vaccine_batch_id' => $validated['vaccine_batch_id'],
            'vaccination_date' => $validated['vaccination_date'],
            'next_due_date' => $validated['next_due_date'],
            'visit_group_id' => $visitGroupId,
            'photo_path' => $photoPath,
            'notes' => $validated['notes'],
        ]);

        // Decrement batch quantity
        $batch->decrementQuantity();

        // Generate certificate if requested
        if ($request->generate_certificate) {
            // TODO: Implement certificate generation
            // $this->generateCertificate($vaccination);
        }

        // Schedule reminder (7 days before due date)
        // TODO: Implement reminder scheduling
        // $this->scheduleReminder($vaccination);

        if ($request->add_another) {
            return redirect()->route('health-worker.vaccinations.create', ['dog_id' => $dog->id])
                ->with('success', 'Vaccination recorded! Add another vaccine for this dog.');
        }

        // Clear visit group from session
        $request->session()->forget('current_visit_group_id');

        return redirect()->route('health-worker.vaccinations.index')
            ->with('success', 'Vaccination recorded successfully!');
    }

    /**
     * Display the specified vaccination.
     */
    public function show(Vaccination $vaccination)
    {
        // Check if health worker owns this record
        if ($vaccination->health_worker_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $vaccination->load(['dog.owner', 'vaccineType', 'vaccineBatch', 'healthWorker']);

        return view('health-worker.vaccinations.show', compact('vaccination'));
    }

    /**
     * Show the form for editing the vaccination.
     */
    public function edit(Vaccination $vaccination)
    {
        // Check if health worker owns this record
        if ($vaccination->health_worker_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow editing within 24 hours
        if ($vaccination->created_at->diffInHours(now()) > 24) {
            return redirect()->route('health-worker.vaccinations.show', $vaccination)
                ->with('error', 'You can only edit vaccinations within 24 hours of creation.');
        }

        $user = Auth::user();
        $vaccineTypes = VaccineType::active()->get();
        $batches = VaccineBatch::where('vaccine_type_id', $vaccination->vaccine_type_id)
            ->forPurok($user->purok)
            ->available()
            ->get();

        return view('health-worker.vaccinations.edit', compact('vaccination', 'vaccineTypes', 'batches'));
    }

    /**
     * Update the specified vaccination.
     */
    public function update(Request $request, Vaccination $vaccination)
    {
        // Check if health worker owns this record
        if ($vaccination->health_worker_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow editing within 24 hours
        if ($vaccination->created_at->diffInHours(now()) > 24) {
            return redirect()->route('health-worker.vaccinations.show', $vaccination)
                ->with('error', 'You can only edit vaccinations within 24 hours of creation.');
        }

        $validated = $request->validate([
            'vaccine_type_id' => 'required|exists:vaccine_types,id',
            'vaccine_batch_id' => 'required|exists:vaccine_batches,id',
            'vaccination_date' => 'required|date|before_or_equal:today',
            'next_due_date' => 'required|date|after:vaccination_date',
            'notes' => 'nullable|string',
        ]);

        $vaccination->update($validated);

        return redirect()->route('health-worker.vaccinations.show', $vaccination)
            ->with('success', 'Vaccination updated successfully!');
    }

    /**
     * Remove the specified vaccination.
     */
    public function destroy(Vaccination $vaccination)
    {
        // Check if health worker owns this record
        if ($vaccination->health_worker_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow deletion within 24 hours
        if ($vaccination->created_at->diffInHours(now()) > 24) {
            return redirect()->route('health-worker.vaccinations.index')
                ->with('error', 'You can only delete vaccinations within 24 hours of creation.');
        }

        // Return quantity to batch
        $vaccination->vaccineBatch->increment('quantity_remaining', 1);

        $vaccination->delete();

        return redirect()->route('health-worker.vaccinations.index')
            ->with('success', 'Vaccination deleted successfully!');
    }

    /**
     * Show all dogs in health worker's purok.
     */
   /**
 * Show all dogs in health worker's purok
 */
public function dogs(Request $request)
{
    $user = Auth::user();
    
    $query = Dog::where('purok', $user->purok)
        ->with(['owner', 'vaccinations' => function($q) {
            $q->latest()->take(1);
        }]);

    // Search filter
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('dog_name', 'like', "%{$search}%")
              ->orWhere('breed', 'like', "%{$search}%")
              ->orWhere('owner_name', 'like', "%{$search}%")
              ->orWhereHas('owner', function($q2) use ($search) {
                  $q2->where('full_name', 'like', "%{$search}%");
              });
        });
    }

    // Status filter
    if ($request->has('status') && $request->status) {
        $status = $request->status;
        $query->whereHas('vaccinations', function($q) use ($status) {
            $latest = Vaccination::select('dog_id')
                ->whereColumn('dog_id', 'dogs.id')
                ->latest('vaccination_date')
                ->limit(1);
            
            if ($status == 'up_to_date') {
                $q->whereRaw("next_due_date > NOW()");
            } elseif ($status == 'due_soon') {
                $q->whereRaw("next_due_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 30 DAY)");
            } elseif ($status == 'overdue') {
                $q->whereRaw("next_due_date < NOW()");
            }
        });
        
        if ($status == 'never_vaccinated') {
            $query->whereDoesntHave('vaccinations');
        }
    }

    $dogs = $query->orderBy('dog_name')->paginate(12);

    return view('health-worker.dogs.index', compact('dogs'));
}

/**
 * Show dogs due for vaccination
 */
public function dogsDue()
{
    $user = Auth::user();
    
    $dogs = Dog::where('purok', $user->purok)
        ->with(['owner', 'vaccinations' => function($q) {
            $q->latest();
        }])
        ->get()
        ->filter(function($dog) {
            $status = $dog->vaccination_status;
            return in_array($status, ['overdue', 'due_soon', 'never_vaccinated']);
        });

    return view('health-worker.dogs.due', compact('dogs'));
}
    /**
     * Search dogs (AJAX).
     */
    public function searchDogs(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('q');

        $dogs = Dog::where('purok', $user->purok)
            ->where(function($query) use ($search) {
                $query->where('dog_name', 'like', "%{$search}%")
                      ->orWhere('owner_name', 'like', "%{$search}%");
            })
            ->with('latestVaccination')
            ->limit(10)
            ->get();

        return response()->json($dogs);
    }

    /**
     * Get available batches for vaccine type (AJAX).
     */
    public function getBatches(Request $request, $vaccineTypeId)
    {
        $user = Auth::user();

        $batches = VaccineBatch::where('vaccine_type_id', $vaccineTypeId)
            ->forPurok($user->purok)
            ->available()
            ->get();

        return response()->json($batches);
    }

    /**
     * Download certificate for vaccination.
     */
    public function downloadCertificate(Vaccination $vaccination)
    {
        // Check if health worker owns this record
        if ($vaccination->health_worker_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // TODO: Implement PDF generation
        return back()->with('info', 'Certificate generation coming soon!');
    }
}