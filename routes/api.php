<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| The API routes are registered without the "/api" prefix to match the
| endpoints required by the technical test: /books and /categories.
|
*/

Route::apiResource('books', BookController::class);
Route::apiResource('categories', CategoryController::class);
