<?php
namespace App\Http\Controllers;

use App\Models\WaterMeter;
use App\Models\Customer;

class WaterMeterController extends Controller
{
    public function createMeter(Customer $customer)
    {
        // safer meter number generation
        $lastId = WaterMeter::max('id') + 1;

        $meterNumber = 'DSM-ILA-WM-' . date('Y') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        WaterMeter::create([
            'customer_id' => $customer->customer_id,
            'meter_number' => $meterNumber,
            'region_code' => 'ARS',
            'district_code' => 'ILA',
            'meter_status' => 'active',
        ]);

        return back()->with('success', 'Water meter created successfully');
    }
}