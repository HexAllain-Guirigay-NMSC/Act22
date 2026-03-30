<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;

// =============================
// AUTH
// =============================

// register -- post
Route::post('register', [LocationController::class, 'register']);

// login -- post
Route::post('login', [LocationController::class, 'login']);

// logout -- post
Route::post('logout', [LocationController::class, 'logout']);


// =============================
// LOCATIONS CRUD
// =============================

// create -- post
Route::post('locations', [LocationController::class, 'create']);

// read -- get
Route::get('locations', [LocationController::class, 'read']);

// read(id) -- get
Route::get('locations/{id}', [LocationController::class, 'read_id']);

// delete -- delete
Route::delete('locations', [LocationController::class, 'delete']);

// update -- put
Route::put('locations', [LocationController::class, 'update']);