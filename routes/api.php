<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('users')->group(function () {
    Route::get('get-user-list', [UserController::class, 'index']);
    Route::post('create-user', [UserController::class, 'store']);
    Route::get('get-user-data', [UserController::class, 'show']);
    Route::put('update-user', [UserController::class, 'update']);
    Route::delete('delete-user', [UserController::class, 'destroy']);
});
