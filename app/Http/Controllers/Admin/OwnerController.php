<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Dog;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display all dog owners
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'owner')->with('dogs');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Purok filter
        if ($request->filled('purok') && $request->purok != 'all') {
            $query->where('purok', $request->purok);
        }

        $owners = $query->paginate(15);
        
        // Statistics
        $totalOwners = User::where('role', 'owner')->count();
        $totalDogs = Dog::count();

        return view('admin.owners.index', compact('owners', 'totalOwners', 'totalDogs'));
    }

    /**
     * Display owner details with dogs and vaccinations
     */
    public function show(User $owner)
    {
        // Ensure we're viewing an owner
        if ($owner->role !== 'owner') {
            abort(404);
        }

        $dogs = $owner->dogs()->with(['vaccinations.vaccineType', 'vaccinations.vaccineBatch'])->get();

        return view('admin.owners.show', compact('owner', 'dogs'));
    }

    /**
     * Delete owner (optional - be careful!)
     */
    public function destroy(User $owner)
    {
        if ($owner->role !== 'owner') {
            return back()->with('error', 'Cannot delete non-owner user');
        }

        // Check if owner has dogs
        if ($owner->dogs()->count() > 0) {
            return back()->with('error', 'Cannot delete owner with registered dogs. Remove dogs first.');
        }

        $ownerName = $owner->full_name;
        $owner->delete();

        return redirect()->route('admin.owners.index')
            ->with('success', "Owner {$ownerName} deleted successfully");
    }
}