{{-- resources/views/dashboard/water-dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
@if(session('generated_password'))
<div id="passwordPopup" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 text-center">
        <h2 class="text-xl font-bold text-blue-600 mb-4">Customer Registered Successfully</h2>
        <p class="mb-2">Generated Password:</p>
        <div class="bg-gray-100 p-3 rounded text-lg font-bold mb-4">{{ session('generated_password') }}</div>
        <p class="text-sm text-gray-500 mb-4">Copy this password and give it to customer</p>
        <button onclick="closePasswordPopup()" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">Close</button>
    </div>
</div>
@endif

{{-- MAIN CONTAINER - NO SCROLL --}}
<div class="h-screen flex flex-col overflow-hidden bg-gradient-to-br from-blue-50 via-white to-cyan-50">
    
    {{-- Sidebar + Main Content - NO SCROLL HERE --}}
    <div class="flex flex-70 overflow-hidden">
        
        {{-- Sidebar - Independent scroll if needed --}}
        <aside class="w-full md:w-80 bg-white shadow-xl border-r border-white-10 flex-shrink-0 overflow-y-auto">
            <div class="p-2 text-center border-b border-gray-100 bg-gradient-to-r from-blue-600 to-cyan-600">
                <div class="w-28 h-28 mx-auto bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                    <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white break-words">{{ Auth::user()->name }}</h3>
                <p class="text-sm text-blue-100 mt-1 break-words">{{ Auth::user()->email }}</p>
                <span class="inline-block bg-white/20 backdrop-blur text-white px-3 py-1 rounded-full text-xs font-medium mt-3">
                    {{ Auth::user()->role }}
                </span>
            </div>

            <div class="p-4">
                <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 px-4">
                    Vitendo vya Msimamizi
                </h4>
                <div class="space-y-2">
                    <button onclick="openRegisterModal()" 
                            class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white transition-all duration-300 shadow-md">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span class="font-medium">registerCustome</span>
                    </button>

                    <button onclick="openClientsModal()" 
                            class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg bg-gradient-to-r from-cyan-500 to-cyan-600 hover:from-cyan-600 hover:to-cyan-700 text-white transition-all duration-300 shadow-md">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span class="font-medium">list_customer</span>
                    </button>

                    <button onclick="openWaterMetersModal()" 
                            class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white transition-all duration-300 shadow-md">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="font-medium">water_meter</span>
                    </button>
                </div>
            </div>
        </aside>

        {{-- Main Content - NO SCROLL ON THIS CONTAINER --}}
        <main class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8">
            <div class="max-w-7xl mx-auto px-2 sm:px-4">
                
                <div class="mb-6 md:mb-8">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">WATER METER RECORD DASHBORD:</h1>
                    <p class="text-gray-500 mt-1">wellcome, {{ Auth::user()->name }}!</p>
                </div>

                {{-- Stats Cards - RESPONSIVE GRID --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
                    <div class="bg-white rounded-xl shadow-md p-4 md:p-5 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs md:text-sm font-medium text-gray-500">Total_customer</p>
                                <p class="text-2xl md:text-3xl font-bold text-gray-800">{{ \App\Models\User::where('role', 'customer')->count() }}</p>
                            </div>
                            <div class="h-10 w-10 md:h-12 md:w-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-4 md:p-5 border-l-4 border-cyan-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs md:text-sm font-medium text-gray-500">water_mete</p>
                                <p class="text-2xl md:text-3xl font-bold text-gray-800">{{ $meters->count() ?? 0 }}</p>
                            </div>
                            <div class="h-10 w-10 md:h-12 md:w-12 bg-cyan-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-4 md:p-5 border-l-4 border-teal-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs md:text-sm font-medium text-gray-500">Today's users</p>
                                <p class="text-2xl md:text-3xl font-bold text-gray-800">{{ \App\Models\User::whereDate('created_at', today())->count() }}</p>
                            </div>
                            <div class="h-10 w-10 md:h-12 md:w-12 bg-teal-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-4 md:p-5 border-l-4 border-emerald-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs md:text-sm font-medium text-gray-500">Monthly payments</p>
                                <p class="text-2xl md:text-3xl font-bold text-gray-800">TSh 0</p>
                            </div>
                            <div class="h-10 w-10 md:h-12 md:w-12 bg-emerald-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Sections --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                    <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            Current_Activities
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="text-gray-600 text-sm">Today's_customer</span>
                                <span class="text-sm font-semibold text-blue-600">{{ \App\Models\User::whereDate('created_at', today())->count() }} customers</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="text-gray-600 text-sm">total_customers</span>
                                <span class="text-sm font-semibold text-gray-800">{{ \App\Models\User::where('role', 'customer')->count() }} customers</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="text-gray-600 text-sm">current meter</span>
                                <span class="text-sm font-semibold text-green-600">{{ $meters->count() ?? 0 }} meter</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600 text-sm">workers</span>
                                <span class="text-sm font-semibold text-gray-800">{{ \App\Models\User::where('role', 'administrator')->count() }} watumiaji</span>
                            </div>
                        </div>
                    </div>
<div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl shadow-md p-4 md:p-6 border border-blue-100">
    <h3 class="text-base md:text-lg font-semibold mb-4 flex items-center text-gray-800">
        <svg class="w-5 h-5 mr-2 flex-shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Taarifa za Mfumo
    </h3>
    <div class="space-y-3">
        <div class="flex justify-between py-2 border-b border-gray-200">
            <span class="text-sm text-gray-600">Branch</span>
            <span class="text-sm font-medium text-gray-800">Conservational and Purity Water</span>
        </div>
        <div class="flex justify-between py-2 border-b border-gray-200">
            <span class="text-sm text-gray-600">Date</span>
            <span class="text-sm font-medium text-gray-800">{{ now()->format('d/m/Y') }}</span>
        </div>
        <div class="flex justify-between py-2">
            <span class="text-sm text-gray-600">Time</span>
            <span class="text-sm font-mono text-gray-800">{{ now()->format('H:i:s') }}</span>
        </div>
    </div>
</div>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- MODALS (Same as before - no changes needed) --}}
{{-- Register Modal --}}
<div id="registerModal" class="modal fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 flex justify-between items-center p-5 border-b bg-gradient-to-r from-blue-600 to-cyan-600 rounded-t-xl">
            <h3 class="text-xl font-semibold text-white">Register_customer</h3>
            <button onclick="closeRegisterModal()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-5 space-y-1.5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full_name *</label>
                    <input type="text" name="full_name" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">phone_number*</label>
                    <input type="tel" name="phone" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                    <input type="text" name="address" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">House_number*</label>
                    <input type="text" name="house_number" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pasport *</label>
                    <input type="file" name="passport_photo" class="w-full border border-gray-300 rounded-lg px-3 py-2" accept="/image*/" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Document/letter*</label>
                    <input type="file" name="document_file" class="w-full border border-gray-300 rounded-lg px-3 py-2" accept=".pdf" required>
                </div>
            </div>
            <div class="sticky bottom-0 flex justify-end gap-3 p-5 border-t bg-gray-50 rounded-b-xl">
                <button type="button" onclick="closeRegisterModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition">close</button>
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-lg transition shadow-md">registerCustomer</button>
            </div>
        </form>
    </div>
</div>

{{-- Clients Modal - Modified to not cover sidebar --}}
<div id="clientsModal" class="modal fixed inset-0 z-50 hidden items-center justify-center p-4" style="margin-left: 320px;">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 flex justify-between items-center p-5 border-b bg-gradient-to-r from-cyan-600 to-teal-600 rounded-t-xl">
            <h3 class="text-xl font-semibold text-white">CUSTOMER'S LIST</h3>
            <button onclick="closeClientsModal()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nme</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone_number</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Possion</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">stutus</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach(\App\Models\User::where('role', 'customer')->get() as $client)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm">{{ $client->id }}</td>
                        <td class="px-4 py-3 text-sm font-medium">{{ $client->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $client->email }}</td>
                        <td class="px-4 py-3 text-sm">{{ $client->phone_number }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="px-2 py-1 text-xs rounded-full {{ $client->role == 'administrator' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' }}">
                                {{ $client->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="px-2 py-1 text-xs rounded-full {{ $client->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $client->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="sticky bottom-0 flex justify-end p-5 border-t bg-gray-50 rounded-b-xl">
            <button onclick="closeClientsModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">Funga</button>
        </div>
    </div>
</div>

{{-- Water Meters Modal --}}
<div id="waterMetersModal" class="modal fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 flex justify-between items-center p-5 border-b bg-gradient-to-r from-teal-600 to-emerald-600 rounded-t-xl">
            <h3 class="text-xl font-semibold text-white">water meters</h3>
            <button onclick="closeWaterMetersModal()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer_name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone_number</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Water_meter</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meters as $meter)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm">{{ $meter->id }}</td>
                        <td class="px-4 py-3 text-sm font-medium">{{ $meter->customer->full_name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm">{{ $meter->customer->phone ?? 'N/A' }}</td>
                        <td class="px-4 py-3">
                            <span class="font-mono font-bold text-teal-700 bg-teal-50 px-3 py-1 rounded-lg text-sm">
                                {{ $meter->meter_number }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="sticky bottom-0 flex justify-end p-5 border-t bg-gray-50 rounded-b-xl">
            <button onclick="closeWaterMetersModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">Funga</button>
        </div>
    </div>
</div>

<script>
    function openRegisterModal() { 
        const modal = document.getElementById('registerModal');
        modal.classList.remove('hidden'); 
        modal.style.display = 'flex'; 
    }
    function closeRegisterModal() { 
        const modal = document.getElementById('registerModal');
        modal.classList.add('hidden'); 
        modal.style.display = 'none'; 
    }
    function openClientsModal() { 
        const modal = document.getElementById('clientsModal');
        modal.classList.remove('hidden'); 
        modal.style.display = 'flex'; 
    }
    function closeClientsModal() { 
        const modal = document.getElementById('clientsModal');
        modal.classList.add('hidden'); 
        modal.style.display = 'none'; 
    }
    function openWaterMetersModal() { 
        const modal = document.getElementById('waterMetersModal');
        modal.classList.remove('hidden'); 
        modal.style.display = 'flex'; 
    }
    function closeWaterMetersModal() { 
        const modal = document.getElementById('waterMetersModal');
        modal.classList.add('hidden'); 
        modal.style.display = 'none'; 
    }
    function closePasswordPopup() { 
        const popup = document.getElementById('passwordPopup');
        if(popup) popup.style.display = 'none'; 
    }
    window.onclick = function(event) {
        let modals = ['registerModal', 'clientsModal', 'waterMetersModal'];
        modals.forEach(id => { 
            let el = document.getElementById(id); 
            if (event.target === el) { 
                el.style.display = 'none'; 
                el.classList.add('hidden'); 
            } 
        });
    }
</script>
<!-- <style>
    /* Ensure sidebar is always visible */
    aside {
        position: relative;
        z-index: 10;
    }
    
    main {
        position: relative;
        z-index: 1;
    }
    
    /* Page content switching */
    .page-content {
        display: none;
    }
    
    .page-content.active {
        display: block;
    }
    
    /* Make sure modals are above everything */
    .modal {
        z-index: 9999;
    }
    
    /* Ensure sidebar buttons are clickable */
    aside button {
        pointer-events: auto;
    }
</style> -->
@endsection