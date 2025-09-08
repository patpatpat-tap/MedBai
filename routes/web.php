<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\RiderLocationController;

Route::get('/', function () {
    return redirect()->route('medicines.index');
});

// Authentication
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Medicines
Route::resource('medicines', MedicineController::class)->only(['index', 'show']);

// Medicine image upload routes
Route::get('medicines/upload-images', [MedicineController::class, 'uploadImages'])->name('medicines.upload-images');
Route::post('medicines/upload-image', [MedicineController::class, 'storeImage'])->name('medicines.store-image');

// Cart
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::post('cart/{medicine}/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('cart/{medicine}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout / Orders
Route::get('checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('orders/place', [OrderController::class, 'place'])->name('orders.place');
Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

// Tracking
Route::get('tracking/{order}', [TrackingController::class, 'show'])->name('tracking.show');

// Pharmacist (protected routes)
Route::middleware(['auth', 'pharmacist'])->group(function () {
    Route::get('pharmacist', [PharmacistController::class, 'dashboard'])->name('pharmacist.dashboard');
    Route::get('pharmacist/prescriptions/{prescription}', [PharmacistController::class, 'review'])->name('pharmacist.review');
    Route::post('pharmacist/prescriptions/{prescription}', [PharmacistController::class, 'updateStatus'])->name('pharmacist.update');
});

// Prescriptions
Route::get('prescriptions/upload', [PrescriptionController::class, 'upload'])->name('prescriptions.upload');
Route::post('prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');

// Vouchers
Route::post('vouchers/apply', [VoucherController::class, 'applyVoucher'])->name('vouchers.apply');

// Rider Location (API routes)
Route::get('api/rider/{rider}/location', [RiderLocationController::class, 'getLocation'])->name('rider.location');
Route::post('api/rider/{rider}/location', [RiderLocationController::class, 'updateLocation'])->name('rider.update-location');
