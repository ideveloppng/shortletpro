<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BookingController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\Host\DashboardController as HostDashboardController;
use App\Http\Controllers\Host\BookingController as HostBookingController; 
use App\Http\Controllers\Admin\ApartmentController as AdminApartmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () { 
    $apartments = \App\Models\Apartment::where('status', 'available')->where('is_approved', true)->latest()->take(3)->get();
    return view('welcome', compact('apartments')); 
})->name('home');

Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/properties', [PageController::class, 'properties'])->name('properties');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/support', [PageController::class, 'support'])->name('support');
Route::get('/apartments/{id}', [PageController::class, 'show'])->name('apartments.show');

/*
|--------------------------------------------------------------------------
| 2. TRAFFIC CONTROLLER
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    return match($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'host'  => redirect()->route('host.dashboard'),
        default => redirect()->route('user.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| 3. CUSTOMER (GUEST) ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:guest'])->prefix('customer')->name('user.')->group(function () {
    
    Route::get('/support', [UserController::class, 'support'])->name('support');

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::patch('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/bookings/{id}/cancel', [UserController::class, 'cancelBooking'])->name('bookings.cancel');
    
    // Dispute Actions for Customer
    Route::get('/disputes/{id}', [UserController::class, 'showDispute'])->name('disputes.show');
    Route::post('/disputes/{id}/reply', [UserController::class, 'replyDispute'])->name('disputes.reply');
    Route::patch('/disputes/{id}/resolve', [UserController::class, 'resolveDispute'])->name('disputes.resolve'); // NEW
});

Route::middleware(['auth'])->group(function () {
    Route::post('/apartments/{id}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking-confirmation/{id}', [BookingController::class, 'success'])->name('bookings.success');
    Route::post('/bookings/{id}/receipt', [BookingController::class, 'uploadReceipt'])->name('bookings.receipt.upload');
    Route::post('/customer/bookings/{id}/dispute', [UserController::class, 'storeDispute'])->name('bookings.dispute');
});

/*
|--------------------------------------------------------------------------
| 4. HOST ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:host'])->prefix('host')->name('host.')->group(function () {
    Route::get('/dashboard', [HostDashboardController::class, 'index'])->name('dashboard');
    Route::resource('apartments', AdminApartmentController::class);
    Route::patch('/apartments/{id}/cleaning-status', [AdminApartmentController::class, 'updateCleaningStatus'])->name('apartments.cleaning');
    Route::get('/bookings', [HostBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [HostBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/confirm', [HostBookingController::class, 'confirmPayment'])->name('bookings.confirm');
    
    // Host Dispute Management
    Route::get('/disputes', [HostBookingController::class, 'disputes'])->name('disputes.index');
    Route::get('/disputes/{id}', [HostBookingController::class, 'showDispute'])->name('disputes.show');
    Route::post('/disputes/{id}/reply', [HostBookingController::class, 'replyDispute'])->name('disputes.reply');
});

/*
|--------------------------------------------------------------------------
| 5. SUPER ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/all-listings', [AdminApartmentController::class, 'index'])->name('apartments.all');
    Route::patch('/apartments/{id}/approve', [AdminApartmentController::class, 'toggleApartmentApproval'])->name('apartments.approve');
    Route::get('/users', [AdminApartmentController::class, 'manageUsers'])->name('users.index');
    Route::patch('/users/{id}/approve', [AdminApartmentController::class, 'toggleUserApproval'])->name('users.approve');
    
    // Financials & Disputes
    Route::get('/financials', [AdminDashboardController::class, 'financials'])->name('financials.index');
    Route::get('/disputes', [AdminDashboardController::class, 'disputes'])->name('disputes.index');
    Route::patch('/disputes/{id}/resolve', [AdminDashboardController::class, 'resolveDispute'])->name('disputes.resolve');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', function () {
    // Fetch 3 random approved & available apartments as suggestions
    $suggestedApartments = \App\Models\Apartment::where('status', 'available')
                            ->where('is_approved', true)
                            ->inRandomOrder()
                            ->take(3)
                            ->get();

    return view('welcome', compact('suggestedApartments'));
})->name('home');

require __DIR__.'/auth.php';