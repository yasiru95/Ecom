<?php

use App\Http\Controllers\API\V1\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('categories', CategoryController::class);