<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiPostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/posts', [ApiPostController::class, 'index']);
    Route::get('/posts/{id}', [ApiPostController::class, 'show']);
    Route::post('/posts', [ApiPostController::class, 'store']);

});
