<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\BloodTestController;
use App\Http\Controllers\LabStaffController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DeliveryPartnerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

    if ($user->isCustomer()) {
        return redirect()->route('customer.dashboard');
    }

    if ($user->isDeliveryPartner()) {
        return redirect()->route('delivery.dashboard');
    }

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isPharmacist()) {
        return redirect()->route('pharmacist.dashboard');
    }

    if ($user->isLabStaff()) {
        return redirect()->route('lab.dashboard');
    }

    return redirect('/');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | Customer Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');

    Route::get('/medicine-store', [MedicineController::class, 'index'])
        ->name('medicine.store');

    Route::get('/prescription-medicines', [MedicineController::class, 'prescriptionMedicines'])
        ->name('medicine.prescription');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add/{medicineId}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::post('/cart/update/{itemId}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::post('/cart/remove/{itemId}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::post('/cart/checkout', [CartController::class, 'checkout'])
        ->name('cart.checkout');

    Route::post('/reminder/{medicineId}', [ReminderController::class, 'store'])
        ->name('reminder.store');

    Route::get('/prescription', [PrescriptionController::class, 'index'])
        ->name('prescription.index');

    Route::post('/prescription/upload', [PrescriptionController::class, 'store'])
        ->name('prescription.store');

    Route::get('/prescription/approved-medicines', [PrescriptionController::class, 'approvedMedicines'])
        ->name('prescription.approved');

    Route::get('/blood-tests', [BloodTestController::class, 'index'])
        ->name('blood.tests');

    Route::post('/blood-tests/book', [BloodTestController::class, 'store'])
        ->name('blood.tests.book');

    Route::get('/blood-test-bookings', [BloodTestController::class, 'bookings'])
        ->name('blood.tests.bookings');

    Route::post('/report/unlock/{reportId}', [ReportController::class, 'unlock'])
        ->name('report.unlock');

    Route::get('/report/download/{reportId}', [ReportController::class, 'download'])
        ->name('report.download');

    /*
    |--------------------------------------------------------------------------
    | Delivery Partner Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/delivery/dashboard', [DeliveryPartnerController::class, 'dashboard'])
        ->name('delivery.dashboard');

    Route::post('/delivery/accept/{id}', [DeliveryPartnerController::class, 'accept'])
        ->name('delivery.accept');

    Route::post('/delivery/cancel/{id}', [DeliveryPartnerController::class, 'cancel'])
        ->name('delivery.cancel');

    Route::post('/delivery/complete/{id}', [DeliveryPartnerController::class, 'complete'])
        ->name('delivery.complete');

    /*
    |--------------------------------------------------------------------------
    | Pharmacist Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/pharmacist/dashboard', [PharmacistController::class, 'dashboard'])
        ->name('pharmacist.dashboard');

    Route::get('/pharmacist/prescriptions', [PharmacistController::class, 'prescriptions'])
        ->name('pharmacist.prescriptions');

    Route::post('/pharmacist/prescription/{id}/approve', [PharmacistController::class, 'approve'])
        ->name('pharmacist.approve');

    Route::post('/pharmacist/prescription/{id}/reject', [PharmacistController::class, 'reject'])
        ->name('pharmacist.reject');

    Route::get('/pharmacist/inventory', [PharmacistController::class, 'inventory'])
        ->name('pharmacist.inventory');

    Route::post('/pharmacist/stock/{id}', [PharmacistController::class, 'updateStock'])
        ->name('pharmacist.stock.update');

    /*
    |--------------------------------------------------------------------------
    | Lab Staff Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/lab/dashboard', [LabStaffController::class, 'dashboard'])
        ->name('lab.dashboard');

    Route::post('/lab/booking/{id}/complete', [LabStaffController::class, 'markCompleted'])
        ->name('lab.booking.complete');

    Route::post('/lab/report/upload/{bookingId}', [ReportController::class, 'store'])
        ->name('lab.report.upload');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])
        ->name('admin.users.toggle');

    Route::get('/inventory', [AdminController::class, 'inventory'])
        ->name('admin.inventory');

    Route::post('/inventory/{id}/toggle-status', [AdminController::class, 'toggleMedicineStatus'])
        ->name('admin.inventory.toggle');

    Route::post('/inventory/{id}/restock', [AdminController::class, 'restockMedicine'])
        ->name('admin.inventory.restock');

    Route::get('/orders', [AdminController::class, 'orders'])
        ->name('admin.orders');

    Route::post('/orders/{id}/cancel', [AdminController::class, 'cancelOrder'])
        ->name('admin.orders.cancel');

    Route::get('/tests', [AdminController::class, 'tests'])
        ->name('admin.tests');
});

require __DIR__.'/auth.php';