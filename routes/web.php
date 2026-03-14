<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OutageController;
use App\Http\Controllers\SubscriptionController;

Route::get('/', [OutageController::class, 'index'])->name('home');
Route::post('/report', [OutageController::class, 'store'])->name('report.store');
Route::get('/dashboard', [OutageController::class, 'dashboard'])->name('dashboard');
Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe.store');