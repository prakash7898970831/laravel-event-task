<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/users/{id?}', [UserController::class, 'getUsers']);

Route::post('/register', [UserController::class, 'register']);
// Route::get('/users', [UserController::class, 'showAll']);
Route::get('/user/{id}', [UserController::class, 'show']);



