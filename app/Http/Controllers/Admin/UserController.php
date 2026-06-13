<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\WaterMeter;

class UserController extends Controller
{
    /**
     * Onyesha fomu ya kusajili customer
     */
    public function create()
    {
        // Hakikisha ni administrator
        if (auth()->check() && auth()->user()->role !== 'administrator') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }

        return view('admin.register-client');
    }

    /**
     * Hifadhi customer mpya kwenye database
     */
    public function store(Request $request)
    {
        // Hakikisha ni administrator
        if (auth()->check() && auth()->user()->role !== 'administrator') {
            return response()->json(['message' => 'Huna ruhusa!'], 403);
        }

        // Validate data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create new customer
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer', // role ya customer
        ]);

        // AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Customer ' . $user->name . ' amesajiliwa kikamilifu!',
                'user' => $user
            ], 201);
        }

        // Normal form submission
        return redirect()->route('admin.clients')
            ->with('success', 'Customer ' . $user->name . ' amesajiliwa kikamilifu!');
    }

    /**
     * Onyesha customers wote tu
     */
    public function index()
    {
        // Hakikisha ni administrator
        if (auth()->check() && auth()->user()->role !== 'administrator') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }

        // Leta customers tu
        $users = User::where('role', 'customer')->get();

        return view('admin.clients', compact('users'));
    }

    /**
     * Futa customer
     */
    public function destroy($id)
    {
        // Hakikisha ni administrator
        if (auth()->check() && auth()->user()->role !== 'administrator') {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu!');
        }

        $user = User::findOrFail($id);

        // Usifute administrator
        if ($user->role === 'administrator') {
            return redirect()->route('admin.clients')
                ->with('error', 'Huwezi kufuta administrator!');
        }

        $user->delete();

        return redirect()->route('admin.clients')
            ->with('success', 'Customer amefutwa kikamilifu!');
    }

    /**
     * Get customers data as JSON
     */
    public function getClientsData()
    {
        if (auth()->check() && auth()->user()->role !== 'administrator') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Leta customers tu
        $clients = User::where('role', 'customer')
            ->get(['id', 'name', 'email', 'created_at']);

        return response()->json($clients);
    }

    /**
     * Dashboard
     */
    public function dashboard()
    {
        $meters = WaterMeter::with('customer')->get();

        return view('admin.dashboard', compact('meters'));
    }
}