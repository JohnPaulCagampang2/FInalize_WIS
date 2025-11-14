<?php

// app/Http/Middleware/CheckApprovalStatus.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckApprovalStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin always has access
            if ($user->role === 'admin') {
                return $next($request);
            }
            
            // Check if user is approved
            if ($user->status !== 'approved') {
                Auth::logout();
                
                $message = match($user->status) {
                    'pending' => 'Your account is pending approval. Please wait for confirmation.',
                    'rejected' => 'Your account has been rejected. Reason: ' . ($user->rejection_reason ?? 'Not specified'),
                    default => 'Your account status is invalid.'
                };
                
                return redirect()->route('login')
                    ->withErrors(['approval' => $message]);
            }
        }
        
        return $next($request);
    }
}