<?php

use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::Post('/register', [AuthController::class, 'register']);
Route::Post('/login', [AuthController::class, 'login']);

Route::apiResource('categories', CategoryController::class)->name('categories.index', 'getcategories');


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
