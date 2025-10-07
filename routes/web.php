<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\c_inController;
use App\Http\Controllers\DashboardController;

// หน้าแรก
Route::get('/KuaKhunPlub', function () {
    return view('welcome');
})->name('kua.khun.plub');

// --------------------- LOGIN & LOGOUT ---------------------
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --------------------- PROTECTED ROUTES ---------------------
Route::middleware(['auth', 'back-history'])->group(function () {

    // Admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Employee
    Route::get('/employee', [EmployeeController::class, 'index'])->name('employee.dashboard');

    // Check In / Check Out
    Route::get('/c_in', [c_inController::class, 'showCheckInPage'])->name('c_in.checkin');
    Route::post('/c_in/in', [c_inController::class, 'checkIn'])->name('c_in.store');
    Route::post('/c_in/out', [c_inController::class, 'checkOut'])->name('c_in.checkout');
});