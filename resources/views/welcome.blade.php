<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SWMRCS</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
                    @else
                        <!-- Button ya Login pekee - hakuna Register -->
                         
                    @endauth
                </div>
            @endif

            <div class="max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex justify-center">
                    <!-- Logo au Icon yako -->
                    <svg viewBox="0 0 316 316" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-20 h-20">
                        <path d="M158 0C71 0 0 71 0 158s71 158 158 158 158-71 158-158S245 0 158 0zm0 286c-71 0-128-57-128-128S87 30 158 30s128 57 128 128-57 128-128 128z" fill="currentColor" class="text-gray-400"/>
                        <path d="M158 70c-49 0-88 39-88 88s39 88 88 88 88-39 88-88-23-52-52-52z" fill="currentColor" class="text-gray-400"/>
                    </svg>
                </div>

                <div class="mt-8 text-center">
                    <h1 class="text-4xl font-bold text-gray-800 dark:text-white mb-4">
                        SWMRCS
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                        Wellcome to work hard. login with your credencials.
                    </p>
                    
                    <!-- Login Button kubwa katikati -->
                    <div class="mt-4">
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-base text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Login
                        </a>
                          
                
                       

                    </div>

                    <!-- Ujumbe kwa wateja wapya -->
                    <div class="mt-8 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded">
                        <p class="text-sm">
                            <strong>Remember:</strong> If have no account coomunicate with staff to Register.
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-16 text-center text-sm text-gray-500 dark:text-gray-400">
                    &copy; {{ date('Y') }} SWMRC. All Right reseved.
                </div>
            </div>
        </div>
    </body>
</html>