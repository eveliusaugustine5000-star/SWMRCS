<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    // Onyesha dashboard ya manager
    public function dashboard()
    {
        // Hakikisha ni manager
        if (auth()->check() && auth()->user()->role !== 'manager') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }
        
        return view('manager.dashboard');
    }

    // Onyesha orodha ya wateja (role = user pekee)
    public function clients()
    {
        // Hakikisha ni manager
        if (auth()->check() && auth()->user()->role !== 'manager') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }
        
        // Chukua wateja wote wenye role = user
        $clients = User::where('role', 'user')->get();
        
        return view('manager.clients', compact('clients'));
    }

    // Onyesha taarifa za mteja mmoja
    public function showClient($id)
    {
        // Hakikisha ni manager
        if (auth()->check() && auth()->user()->role !== 'manager') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }
        
        $client = User::where('role', 'user')->findOrFail($id);
        return view('manager.client-details', compact('client'));
    }
}