<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

// Platform OAuth connect — session-authenticated browser navigations
Route::middleware('auth')->group(function () {
    Route::get('/auth/{platform}/redirect', [OAuthController::class, 'redirect'])
        ->whereIn('platform', ['youtube', 'tiktok']);
});

// Callback stays outside the auth wall so an expired session mid-flow gets a
// friendly redirect back to the SPA instead of a login exception
Route::get('/auth/{platform}/callback', [OAuthController::class, 'callback'])
    ->whereIn('platform', ['youtube', 'tiktok']);
