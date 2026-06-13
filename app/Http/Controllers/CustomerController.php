<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WaterMeter;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:150',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'house_number' => 'nullable|string',
            'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

         // Generate password
        $plainPassword = Str::random(10);


           $passportPath = null;
        $documentPath = null;
        
        if ($request->hasFile('passport_photo')) {
            $passportPath = $request->file('passport_photo')->store('passports', 'public');
        }
        
        if ($request->hasFile('document_file')) {
            $documentPath = $request->file('document_file')->store('documents', 'public');
        }
        // Create user
        $user = User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone,
            'password' => Hash::make($plainPassword),
            'role' => 'customer',
            'status' => 'active',
            'must_change_password' => true,
        ]);

        // Customer ID
        $customerId = 'CUST-' . time();

        // Create customer
        $customer = Customer::create([
            'customer_id' => $customerId,
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'house_number' => $request->house_number,
             'passport_photo' => $passportPath,     // 👈 Ongeza hii
    'document_file' => $documentPath,      // 👈 Ongeza hii
        ]);

        // Generate meter number
       $last = WaterMeter::count() + 1;
$meterNumber = 'DSM-ILA-WM-' . date('Y') . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);

        // Create water meter
        WaterMeter::create([
            'customer_id' => $customer->customer_id,
            'meter_number' => $meterNumber,
            'region_code' => 'DSM',
            'district_code' => 'ILA',
            'meter_status' => 'active',
        ]);

        return back()
            ->with('success', 'Customer & Meter created successfully')
            ->with('generated_password', $plainPassword);
    } 
}