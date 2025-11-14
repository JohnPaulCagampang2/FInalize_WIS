<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    // REMOVE the __construct method!
    
    public function dashboard()
    {
        $user = Auth::user();
        $dogs = $user->dogs()->get();

        return view('owner.dashboard', compact('user', 'dogs'));
    }
}