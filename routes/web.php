<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\c_inController;


Route::get('/KuaKhunPlub', function () {
    return view('welcome');
})->name('kua.khun.plub');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});




//----------------------------------------------------------------------------------------

//Route::get('/KuaKhunPlub', [LoginController::class, 'showLoginForm'])->name('login');


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

Route::get('/employee', [EmployeeController::class, 'index'])
    ->middleware(['auth'])
    ->name('employee.dashboard');

//----------------------------------------------------------------------------------------

Route::get('/c_in', [c_inController::class, 'showCheckInPage'])
    ->middleware(['auth'])
    ->name('c_in.checkin');

Route::post('/c_in/in', [c_inController::class, 'checkIn'])
    ->middleware(['auth'])
    ->name('c_in.store');

Route::post('/c_in/out', [c_inController::class, 'checkOut'])
    ->middleware(['auth'])
    ->name('c_in.checkout');