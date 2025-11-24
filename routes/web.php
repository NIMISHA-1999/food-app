<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FoodController;

// Route::get('/', [FoodController::class, 'categories']);
Route::get('/', [FoodController::class, 'index']);
Route::get('/random', [FoodController::class, 'index']);

// Route::get('/category/{category}', [FoodController::class, 'list']);

