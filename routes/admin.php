<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


// Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');


Route::controller(UserController::class)->group(function () {
    Route::post('users/{user}/restore', 'restore')->name('users.restore');
    Route::get('users/trashed', 'trashed')->name('users.trashed');
});
Route::resource('users', UserController::class);
Route::resource('blogs', BlogController::class);


