@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                <!-- Kichwa na button ya kusajili -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">📋 Customer's List</h2>
                    <a href="{{ route('admin.register-client') }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + Register Customer*
                    </a>
                </div>

                <!-- Ujumbe wa mafanikio -->
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Ujumbe wa kosa -->
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Angalia kama kuna wateja -->
                @if(isset($users) && $users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border px-4 py-2 text-left">S/NO</th>
                                    <th class="border px-4 py-2 text-left">Full Name</th>
                                    <th class="border px-4 py-2 text-left">Email(Email)</th>
                                    <th class="border px-4 py-2 text-left">Account Type</th>
                                    <th class="border px-4 py-2 text-left">Phone Number</th>

                                    <th class="border px-4 py-2 text-left">Date to register</th>
                                    <th class="border px-4 py-2 text-center">Action</th>
                                 </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="border px-4 py-2 font-medium">{{ $user->name }}</td>
                                    <td class="border px-4 py-2">{{ $user->email }}</td>
                                    <td class="border px-4 py-2">{{ $user->phone_number }}</td>

                                    <td class="border px-4 py-2">
                                        @if($user->role == 'manager')
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                                👔 Manager
                                            </span>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">
                                                👤 User
                                            </span>
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2">{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        <form action="{{ route('admin.delete-client', $user->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Je, una uhakika unataka kufuta {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </td>
                                 </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Muhtasari -->
                    <div class="mt-4 p-3 bg-gray-100 rounded">
                        <p class="text-sm text-gray-600">
                            <strong>total customer:</strong> {{ $users->count() }}
                        </p>
                    </div>
                @else
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 px-4 py-3 rounded">
                        <p class="font-bold">⚠️ N current customer!</p>
                        <p class="text-sm">click "<strong>register new customer</strong>" Start to register customer.</p>
                    </div>
                @endif

                <!-- Button ya kurudi dashboard -->
                <div class="mt-4">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="text-blue-66 hover:text-green-500 text-sm">
                        ← back to dashbord
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection