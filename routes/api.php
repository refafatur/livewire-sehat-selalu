<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoketController;
use App\Http\Controllers\Api\AntrianController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Loket routes
Route::apiResource('lokets', LoketController::class);
Route::get('lokets/{loket}/current', [LoketController::class, 'getCurrentAntrian']);
Route::get('lokets/{loket}/next', [LoketController::class, 'getNextAntrian']);
Route::get('lokets/{loket}/stats', [LoketController::class, 'getStats']);

// Antrian routes - Special routes first
Route::get('antrians/display', [AntrianController::class, 'getDisplay']);
Route::get('antrians/called', [AntrianController::class, 'getCalled']);
Route::get('antrians/stats', [AntrianController::class, 'getStats']);
Route::post('lokets/{loket}/take', [AntrianController::class, 'take']);

// Antrian resource routes
Route::apiResource('antrians', AntrianController::class);
Route::post('antrians/{antrian}/status', [AntrianController::class, 'updateStatus']);
