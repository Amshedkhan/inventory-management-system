<?php

use App\Http\Controllers\{AuthController, DashboardController, UserManagmentController, RequisitionController};
use Illuminate\Support\Facades\Route;



Route::get('/', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
Route::get('/forget-password',[AuthController::class, 'forgetPasswordPage'])->name('forget.password.page');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('user', RequisitionController::class);
    Route::resource('requisitions', RequisitionController::class);
    Route::get('requisitions/data', [RequisitionController::class, 'data'])->name('requisitions.data');
});



// Route::get('requisitions', [RequisitionController::class, 'index'])->name('requisitions.index');
// Route::get('requisitions/data', [RequisitionController::class, 'data'])->name('requisitions.data');
// Route::get('requisitions/create', [RequisitionController::class, 'create'])->name('requisitions.create');



