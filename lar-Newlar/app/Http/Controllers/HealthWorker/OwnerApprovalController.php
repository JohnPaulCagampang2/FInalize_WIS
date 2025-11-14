<?php

// app/Http/Controllers/HealthWorker/OwnerApprovalController.php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerApprovalController extends Controller
{
    /**
     * Display pending owners in health worker's purok
     */
    public function pendingOwners()
    {
        $user = Auth::user();
        
        $pendingOwners = User::where('role', 'owner')
            ->where('purok', $user->purok)
            ->where('status', 'pending')
            ->with('dogs')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $approvedCount = User::where('role', 'owner')
            ->where('purok', $user->purok)
            ->where('status', 'approved')
            ->count();
        
        $rejectedCount = User::where('role', 'owner')
            ->where('purok', $user->purok)
            ->where('status', 'rejected')
            ->count();

        return view('health-worker.approvals.owners', compact(
    'user',
    'pendingOwners',
    'approvedCount',
    'rejectedCount'
));
    }

    /**
     * Approve owner
     */
    public function approveOwner(User $user)
    {
        $currentUser = Auth::user();
        
        // Check if owner is in the same purok
        if ($user->purok !== $currentUser->purok) {
            return back()->with('error', 'You can only approve owners in your assigned Purok.');
        }

        if ($user->role !== 'owner') {
            return back()->with('error', 'Invalid user type.');
        }

        $user->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "{$user->full_name} has been approved!");
    }

    /**
     * Reject owner
     */
    public function rejectOwner(Request $request, User $user)
    {
        $currentUser = Auth::user();
        
        // Check if owner is in the same purok
        if ($user->purok !== $currentUser->purok) {
            return back()->with('error', 'You can only reject owners in your assigned Purok.');
        }

        if ($user->role !== 'owner') {
            return back()->with('error', 'Invalid user type.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $user->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', "{$user->full_name} has been rejected.");
    }

    /**
     * Display all owners with status filter
     */
    public function allOwners(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status', 'all');
        
        $query = User::where('role', 'owner')
            ->where('purok', $user->purok)
            ->with('dogs')
            ->orderBy('created_at', 'desc');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $owners = $query->paginate(20);
        
        $counts = [
            'all' => User::where('role', 'owner')->where('purok', $user->purok)->count(),
            'pending' => User::where('role', 'owner')->where('purok', $user->purok)->where('status', 'pending')->count(),
            'approved' => User::where('role', 'owner')->where('purok', $user->purok)->where('status', 'approved')->count(),
            'rejected' => User::where('role', 'owner')->where('purok', $user->purok)->where('status', 'rejected')->count(),
        ];

        return view('health-worker.approvals.all-owners', compact('user', 'owners', 'counts', 'status'));
    }
}