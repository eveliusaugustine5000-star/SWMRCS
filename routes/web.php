<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\ManagerController;
use App\Http\Controllers\Manager\ClientController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerDashboardController;


Route::get('/', function () {
    return view('welcome');
});


// Customer Dashboard Route
Route::middleware(['auth', 'check.password'])->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/change-password', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/change-password', [PasswordController::class, 'update'])->name('password.update');
});


Route::middleware(['auth', 'check.password'])->group(function () {
    Route::get('/water-dashboard', [DashboardController::class, 'index'])->name('water.dashboard');
});
/*
| DASHBOARD BASED ON ROLE
|--------------------------------------------------------------------------
*/

// ADMIN DASHBOARD

    

// DEFAULT DASHBOARD (FOR NORMAL USERS)
Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'administrator') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role == 'manager') {
        return redirect()->route('manager.dashboard');
    }
    
    // if ($user->role == 'customer') {
    //     return redirect()->route('customer.dashboard'); // 👈 ONGEA HII
    // }

    return view('dashboard');
    

})->middleware(['auth','verified'])->name('dashboard');

Route::middleware(['auth', 'role:administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('admin.dashboard'))
            ->name('dashboard');

        Route::get('/clients', [App\Http\Controllers\Admin\UserController::class, 'index'])
            ->name('clients');

        Route::get('/register-client', [App\Http\Controllers\Admin\UserController::class, 'create'])
            ->name('register-client');

        Route::post('/register-client', [App\Http\Controllers\Admin\UserController::class, 'store'])
            ->name('store-client');

        Route::delete('/client/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])
            ->name('delete-client');
    });
Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('clients', ClientController::class);
    });

Route::post('/customers/store', [CustomerController::class, 'store'])
    ->name('customers.store');

Route::get('/admin/dashboard', [UserController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware(['auth', 'role:administrator']);

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});





require __DIR__.'/auth.php';