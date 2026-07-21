<?php

use App\Http\Controllers\PlatformAccountController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::get('/platform-accounts', [PlatformAccountController::class, 'index']);
    Route::delete('/platform-accounts/{platformAccount}', [PlatformAccountController::class, 'destroy']);
});
