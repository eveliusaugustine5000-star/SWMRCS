<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\WaterMeter;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $customer = Customer::where('user_id', $user->id)->first();
        $waterMeter = null;
        
        if ($customer) {
            $waterMeter = WaterMeter::where('customer_id', $customer->customer_id)->first();
        }
        
        return view('dashboard', compact('customer', 'user', 'waterMeter'));
    }
}