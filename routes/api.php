<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PetsController;
use App\Http\Controllers\Api\SpeciesController;
use App\Http\Controllers\Api\BreedController;

// Public
Route::post('/login', [AuthController::class, 'login']); 
Route::post('/register', [UserController::class, 'store']); 
Route::get('/pets', [PetsController::class, 'index']);
Route::get('/pets/{id}', [PetsController::class, 'show']);
Route::patch('/pets/{id}/status', [PetsController::class, 'updateStatus']);
Route::get('/species', [SpeciesController::class, 'index']);
Route::get('/breeds', [BreedController::class, 'index']); 

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    // --- Admin
    Route::middleware('admin')->group(function () {
        Route::post('/pets', [PetsController::class, 'store']);
        Route::put('/pets/{id}', [PetsController::class, 'update']);
        Route::delete('/pets/{id}', [PetsController::class, 'destroy']);
        Route::apiResource('species', SpeciesController::class)->except(['index']);
        Route::apiResource('breeds', BreedController::class)->except(['index']);
        Route::apiResource('users', UserController::class);
    });
});