<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PetsController;
use App\Http\Controllers\Api\SpeciesController;
use App\Http\Controllers\Api\BreedController;
use App\Http\Controllers\Api\RoleController;

Route::post('/login', [AuthController::class, 'login']); 
Route::post('/register', [UserController::class, 'store']);
Route::get('/pets', [PetsController::class, 'index']);
Route::get('/pets/{id}', [PetsController::class, 'show']);
Route::get('/species', [SpeciesController::class, 'index']);
Route::get('/breeds', [BreedController::class, 'index']); 

Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/pets/{id}/status', [PetsController::class, 'updateStatus']);

    Route::middleware('permission:manage users')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    Route::middleware('permission:manage roles')->group(function () {
        Route::get('/permissions', [RoleController::class, 'getAllPermissions']);
        Route::post('/permissions', [RoleController::class, 'storePermission']);
        Route::get('/roles', [RoleController::class, 'index']);
        Route::post('/roles', [RoleController::class, 'store']);
        Route::put('/roles/{id}', [RoleController::class, 'update']);
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
    });

    Route::middleware('permission:manage species|manage breeds')->group(function () {
        Route::apiResource('species', SpeciesController::class)->except(['index']);
        Route::apiResource('breeds', BreedController::class)->except(['index']);
    });

    Route::middleware('permission:manage pets | manage adoption')->group(function () {
        Route::post('/pets', [PetsController::class, 'store']);
        Route::put('/pets/{id}', [PetsController::class, 'update']);
        Route::delete('/pets/{id}', [PetsController::class, 'destroy']);
    });

});