<?php

use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\API\V1\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('categories', CategoryController::class);
Route::get('/categories/search/{name}', [CategoryController::class, 'search']);
Route::get('/categories/{category}/meta-fields', [CategoryController::class, 'getMetaFields']);
Route::get('/item/{item}/cat-meta-fields/{catMetaField}/item-meta-values', [ItemController::class, 'getItemMetaValues']);
Route::get('/categories/{category}/items/{item}/meta-values', [ItemController::class, 'getMetaValues']);
Route::apiResource('categories.items', ItemController::class);


Route::get('/', function () {
    return view('welcome');
});
