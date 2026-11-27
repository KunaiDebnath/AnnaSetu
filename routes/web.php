<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DonationRequestController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FoodDonationController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active.organisation'])
    ->name('dashboard');

Route::middleware(['auth', 'active.organisation'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Donation Requests
    Route::get('/requests', [DonationRequestController::class, 'index'])
        ->name('requests.index');

    Route::get('/requests/create/{donation}', [DonationRequestController::class, 'create'])
        ->name('requests.create');

    Route::post('/requests/{donation}', [DonationRequestController::class, 'store'])
        ->name('requests.store');

    Route::get('/incoming-requests', [DonationRequestController::class, 'incoming'])
        ->name('requests.incoming');

    Route::patch('/requests/{donationRequest}/status', [
        DonationRequestController::class,
        'updateStatus',
    ])->name('requests.updateStatus');

    // Food Donations
    Route::resource('donations', FoodDonationController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Donor Registration
    Route::get('/donors/register', [DonorController::class, 'create'])
        ->name('donors.create');

    Route::post('/donors/register', [DonorController::class, 'store'])
        ->name('donors.store');

    // Organisation Switcher
    Route::post('/switch-organisation', [
        OrganisationController::class,
        'switch',
    ])->name('organisation.switch');

    // Organisation Verification (Admin)
    Route::patch('/organisations/{organisation}/verify', [
        OrganisationController::class,
        'verify',
    ])->name('organisations.verify');

    // Deliveries & Handover Logistics
    Route::get('/deliveries', [DeliveryController::class, 'index'])
        ->name('deliveries.index');

    Route::patch('/deliveries/{donation}/handover', [DeliveryController::class, 'confirmHandover'])
        ->name('deliveries.handover');

    Route::patch('/deliveries/{donation}/complete', [DeliveryController::class, 'confirmCompletion'])
        ->name('deliveries.complete');

    Route::get('/deliveries/{donation}/slip', [DeliveryController::class, 'printSlip'])
        ->name('deliveries.slip');

});

require __DIR__.'/auth.php';
