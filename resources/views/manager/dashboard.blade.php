@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Card Kuu -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            
            <!-- Header na Gradient Background -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 sm:p-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                            Karibu, {{ Auth::user()->name }}!
                        </h1>
                        <p class="text-blue-100 text-sm sm:text-base">
                            Hii ni dashboard yako ya usimamizi wa wateja
                        </p>
                    </div>
                    <div class="hidden sm:block">
                        <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Content Body -->
            <div class="p-6 sm:p-8">
                
                <!-- Taarifa za User Card -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-200">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Jina Kamili</p>
                            <p class="text-gray-800 font-medium">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Barua pepe (Email)</p>
                            <p class="text-gray-800 font-medium">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Aina ya Akaunti</p>
                            <p class="text-gray-800 font-medium">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">{{ Auth::user()->role }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Button ya Orodha ya Wateja -->
                <div class="mb-8">
                    <a href="{{ route('manager.clients.index') }}"
                       class="group relative inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold rounded-lg transition duration-300 ease-in-out transform hover:scale-105 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                       customer's list
                        <span class="absolute right-3 opacity-0 group-hover:opacity-100 transition-opacity">→</span>
                    </a>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <!-- Card 1: Jumla ya Wateja -->
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white shadow-lg transform hover:scale-105 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm uppercase tracking-wide">Total customer</p>
                                <p class="text-3xl font-bold mt-1">{{ \App\Models\User::where('role', 'user')->count() }}</p>
                            </div>
                            <div>
                                <svg class="w-10 h-10 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Wateja Wapya Leo -->
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white shadow-lg transform hover:scale-105 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm uppercase tracking-wide">new customer (Leo)</p>
                                <p class="text-3xl font-bold mt-1">{{ \App\Models\User::where('role', 'user')->whereDate('created_at', today())->count() }}</p>
                            </div>
                            <div>
                                <svg class="w-10 h-10 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Wateja Wiki Hii -->
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white shadow-lg transform hover:scale-105 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm uppercase tracking-wide">Wateja Wiki Hii</p>
                                <p class="text-3xl font-bold mt-1">{{ \App\Models\User::where('role', 'user')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</p>
                            </div>
                            <div>
                                <svg class="w-10 h-10 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Wateja Mwezi Huu -->
                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-5 text-white shadow-lg transform hover:scale-105 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm uppercase tracking-wide">Wateja Mwezi Huu</p>
                                <p class="text-3xl font-bold mt-1">{{ \App\Models\User::where('role', 'user')->whereMonth('created_at', now()->month)->count() }}</p>
                            </div>
                            <div>
                                <svg class="w-10 h-10 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                
                <!-- Footer Info -->
                <div class="mt-6 text-center text-sm text-gray-500">
                    <p>© {{ date('Y') }} SWMRC - Mfumo wa Usimamizi wa Wateja</p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection