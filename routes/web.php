<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/',[AuthController::class,'loginPage'])->name('login.page');
Route::get('/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');
