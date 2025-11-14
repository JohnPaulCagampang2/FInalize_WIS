<?php

// app/Http/Controllers/Admin/ApprovalController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    /**
     * Display pending health workers
     */
    public function pendingHealthWorkers()
    {
        $pendingHealthWorkers = User::where('role', 'health_worker')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $approvedCount = User::where('role', 'health_worker')
            ->where('status', 'approved')
            ->count();
        
        $rejectedCount = User::where('role', 'health_worker')
            ->where('status', 'rejected')
            ->count();

        return view('admin.approvals.health-workers', compact(
            'pendingHealthWorkers',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Approve health worker
     */
    public function approveHealthWorker(User $user)
    {
        if ($user->role !== 'health_worker') {
            return back()->with('error', 'Invalid user type.');
        }

        $user->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "{$user->full_name} has been approved as a Health Worker!");
    }

    /**
     * Reject health worker
     */
    public function rejectHealthWorker(Request $request, User $user)
    {
        if ($user->role !== 'health_worker') {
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
     * Display all health workers with status filter
     */
    public function allHealthWorkers(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = User::where('role', 'health_worker')
            ->orderBy('created_at', 'desc');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $healthWorkers = $query->paginate(20);
        
        $counts = [
            'all' => User::where('role', 'health_worker')->count(),
            'pending' => User::where('role', 'health_worker')->where('status', 'pending')->count(),
            'approved' => User::where('role', 'health_worker')->where('status', 'approved')->count(),
            'rejected' => User::where('role', 'health_worker')->where('status', 'rejected')->count(),
        ];

        return view('admin.approvals.all-health-workers', compact('healthWorkers', 'counts', 'status'));
    }
}