<?php

// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Admin can always login
            if ($user->role === 'admin') {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome back, Admin!');
            }
            
            // Check approval status for non-admin users
            if ($user->status === 'pending') {
                Auth::logout();
                return back()->withErrors([
                    'approval' => 'Your account is pending approval. Please wait for confirmation.'
                ]);
            }
            
            if ($user->status === 'rejected') {
                Auth::logout();
                return back()->withErrors([
                    'approval' => 'Your account has been rejected. Reason: ' . ($user->rejection_reason ?? 'Not specified')
                ]);
            }
            
            // Approved users can login
            $request->session()->regenerate();
            
            return match($user->role) {
                'health_worker' => redirect()->route('health-worker.dashboard')
                    ->with('success', 'Welcome back!'),
                'owner' => redirect()->route('owner.dashboard')
                    ->with('success', 'Welcome back!'),
                default => redirect('/')->with('error', 'Invalid role')
            };
        }

        return back()->withErrors([
            'username' => 'Invalid credentials.',
        ]);
    }

    public function showHealthWorkerRegister()
    {
        return view('auth.register-health-worker');
    }

    public function registerHealthWorker(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'purok' => 'required|in:Purok 1,Purok 2,Purok 3,Purok 4,Purok 5,Purok 6,Purok 7',
        ]);

        User::create([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => 'health_worker',
            'purok' => $validated['purok'],
            'status' => 'pending', // Set as pending
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please wait for admin approval before logging in.');
    }

    public function showOwnerRegister()
    {
        return view('auth.register-owner');
    }

    public function registerOwner(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'owner_name' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
            'dog_name' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'birth_year' => 'required|integer|min:2000|max:' . date('Y'),
            'birth_month' => 'required|integer|min:1|max:12',
            'purok' => 'required|in:Purok 1,Purok 2,Purok 3,Purok 4,Purok 5,Purok 6,Purok 7',
        ]);

        $owner = User::create([
            'full_name' => $validated['owner_name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => 'owner',
            'purok' => $validated['purok'],
            'status' => 'pending', // Set as pending
        ]);

        Dog::create([
            'owner_id' => $owner->id,
            'dog_name' => $validated['dog_name'],
            'breed' => $validated['breed'],
            'birth_year' => $validated['birth_year'],
            'birth_month' => $validated['birth_month'],
            'purok' => $validated['purok'],
            'owner_name' => $validated['owner_name'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please wait for health worker approval in your Purok.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}