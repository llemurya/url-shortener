<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortLinkController;

Route::get('/', [ShortLinkController::class, 'create'])
    ->name('shortlinks.create');

Route::post('/shorten', [ShortLinkController::class, 'store'])
    ->name('shortlinks.store');

Route::post('/shorten/email', [ShortLinkController::class, 'saveEmail'])
    ->name('shortlinks.email');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/{code}', [ShortLinkController::class, 'redirect'])
    ->where('code', '[A-Za-z0-9]+');
