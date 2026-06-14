<?php

use App\Http\Controllers\AdminChatsController;
use App\Http\Controllers\AdminGallonManagementController;
use App\Http\Controllers\AdminOrdersController;
use App\Http\Controllers\AdminRegistrationsController;
use App\Http\Controllers\AdminRoutingController;
use App\Http\Controllers\Auth\AdminLoginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.home')->name('landing.home');
Route::view('/about', 'landing.about')->name('landing.about');

Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminLoginController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.perform');

Route::middleware(['admin.auth', 'admin.firestore_snapshot'])->group(function () {
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    Route::view('/admin', 'admin_dashboard')->name('admin.dashboard');
    Route::get('/admin/orders', AdminOrdersController::class)->name('admin.orders');
    Route::post('/admin/orders/approve-transit', [AdminOrdersController::class, 'approveInTransit'])
        ->middleware('throttle:30,1')
        ->name('admin.orders.approve-transit');
    Route::get('/admin/registrations', AdminRegistrationsController::class)->name('admin.registrations');
    Route::post('/admin/registrations/approve', [AdminRegistrationsController::class, 'approve'])
        ->middleware('throttle:30,1')
        ->name('admin.registrations.approve');
    Route::post('/admin/registrations/remove', [AdminRegistrationsController::class, 'remove'])
        ->middleware('throttle:30,1')
        ->name('admin.registrations.remove');
    Route::get('/admin/gallon-management', AdminGallonManagementController::class)->name('admin.gallon-management');
    Route::post('/admin/gallon-management/mark-returned', [AdminGallonManagementController::class, 'markReturned'])
        ->middleware('throttle:30,1')
        ->name('admin.gallon-management.mark-returned');
    Route::get('/admin/routing', AdminRoutingController::class)->name('admin.routing');
    Route::view('/admin/history', 'admin_dashboard')->name('admin.history');
    Route::get('/admin/chats', AdminChatsController::class)->name('admin.chats');
});
