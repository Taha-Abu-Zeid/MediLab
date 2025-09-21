<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StatsController;


Route::get('/', function () {
    return view('layouts.admin-layout');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('admin:moderator')->get('test', function () {
    return "Test page";
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->group(function () {
    Route::resource('departments', DepartmentController::class);
    Route::resource('doctors', DoctorController::class);
});




Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/doctors/{department}', [AppointmentController::class, 'getDoctors']);

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


require __DIR__ . '/auth.php';
// require __DIR__ . '/admin.php';
