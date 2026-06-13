<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Hakuna constructor - middleware itawekwa kwenye routes

    public function customerDashboard()
    {
        $user = Auth::user();
        return view('dashboards.customer', compact('user'));
    }

    public function managerDashboard()
    {
        $user = Auth::user();
        return view('dashboards.manager', compact('user'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        return view('dashboards.admin', compact('user'));
    }
}