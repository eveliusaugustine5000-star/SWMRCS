@extends('layouts.app')

@section('content')
@php
    use App\Models\Customer;
    use App\Models\WaterMeter;
    
    $user = Auth::user();
    $customer = Customer::where('user_id', $user->id)->first();
    $waterMeter = null;
    
    if ($customer) {
        $waterMeter = WaterMeter::where('customer_id', $customer->customer_id)->first();
    }
    
    // If no customer record, create a dummy from user data
    if (!$customer) {
        $customer = new \stdClass();
        $customer->full_name = $user->name;
        $customer->email = $user->email;
        $customer->phone = $user->phone_number;
        $customer->address = 'Not Provided';
        $customer->house_number = 'Not Provided';
        $customer->customer_id = 'N/A';
        $customer->passport_photo = null;
        $customer->document_file = null;
        $customer->waterMeter = null;
        $customer->created_at = $user->created_at;
    }
@endphp

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-cyan-50">
    
    {{-- Customer Dashboard Container --}}
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        
        {{-- Welcome Header --}}
        <div class="mb-8">
            <h6 class="text-1xl md:text-4xl font-bold text-gray-800">My Dashboard</h6>
            <p class="text-gray-500 mt-1">Welcome back, {{ $customer->full_name ?? $user->name }}!</p>
        </div>

        {{-- Stats Cards Row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            {{-- Account Status Card --}}
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 {{ $user->status == 'active' ? 'border-green-500' : 'border-red-500' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Account Status</p>
                        <p class="text-2xl font-bold mt-1 {{ $user->status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                            {{ ucfirst($user->status ?? 'Active') }}
                        </p>
                    </div>
                    <div class="h-12 w-12 {{ $user->status == 'active' ? 'bg-green-100' : 'bg-red-100' }} rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 {{ $user->status == 'active' ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Water Meter Number Card --}}
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-cyan-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Water Meter Number</p>
                        <p class="text-xl font-bold text-gray-800 mt-1 font-mono">
                            {{ $waterMeter->meter_number ?? ($customer->waterMeter->meter_number ?? 'Not Assigned') }}
                        </p>
                    </div>
                    <div class="h-12 w-12 bg-cyan-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Current Bill Card --}}
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Current Bill</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1">TSh 0.00</p>
                    </div>
                    <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Last Reading Date Card --}}
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-teal-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Last Meter Reading</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">Defaults</p>
                    </div>
                    <div class="h-12 w-12 bg-teal-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Personal Information Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            {{-- Customer Details Card --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        My Information
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Full Name</span>
                        <span class="text-gray-800">{{ $customer->full_name ?? $user->name }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Email Address</span>
                        <span class="text-gray-800">{{ $user->email }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Phone Number</span>
                        <span class="text-gray-800">{{ $customer->phone ?? $user->phone_number }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Physical Address</span>
                        <span class="text-gray-800">{{ $customer->address ?? 'Not Provided' }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">House Number</span>
                        <span class="text-gray-800">{{ $customer->house_number ?? 'Not Provided' }}</span>
                    </div>
                    <!-- <div class="flex flex-col sm:flex-row sm:justify-between py-2">
                        <span class="text-gray-600 font-medium">Customer ID</span>
                        <span class="text-gray-800 font-mono">{{ $customer->customer_id ?? 'N/A' }}</span>
                    </div> -->
                </div>
            </div>

            {{-- Water Meter Information Card --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-teal-600 to-emerald-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Water Meter Information
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Meter Number</span>
                        <span class="text-gray-800 font-mono font-bold text-teal-700">{{ $waterMeter->meter_number ?? ($customer->waterMeter->meter_number ?? 'Not Assigned') }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Meter Status</span>
                        <span class="inline-flex items-center">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                            <span class="text-gray-800">{{ $waterMeter->meter_status ?? ($customer->waterMeter->meter_status ?? 'Active') }}</span>
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Installation Date</span>
                        <span class="text-gray-800">{{ isset($customer->created_at) && $customer->created_at ? $customer->created_at->format('d/m/Y') : 'N/A' }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Region/District</span>
                        <span class="text-gray-800">{{ $waterMeter->region_code ?? ($customer->waterMeter->region_code ?? 'DSM') }} / {{ $waterMeter->district_code ?? ($customer->waterMeter->district_code ?? 'ILA') }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between py-2">
                        <span class="text-gray-600 font-medium">Registration Date</span>
                        <span class="text-gray-800">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        
        {{-- Contact Support Section --}}
        {{-- Contact Support Section --}}
<div class="bg-gradient-to-br from-blue-600 to-cyan-600 rounded-xl shadow-md overflow-hidden">
    <div class="px-6 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Need Help?</h3>
                    <p class="text-blue-100">Contact our administrator</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                @php
                    $administrator = \App\Models\User::where('role', 'administrator')->first();
                    $adminPhone = $administrator->phone_number ?? '+255 123 456 789';
                @endphp
                <div class="flex items-center space-x-2 text-white bg-white/10 px-4 py-2 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="font-semibold">{{ $adminPhone }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection