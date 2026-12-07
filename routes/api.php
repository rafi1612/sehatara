<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/articles', [ApiController::class, 'articles']);
Route::get('/articles/{article}', [ApiController::class, 'article']);
Route::get('/recipes', [ApiController::class, 'recipes']);
Route::get('/recipes/{recipe}', [ApiController::class, 'recipe']);
Route::get('/medicines', [ApiController::class, 'medicines']);
Route::get('/medicines/{medicine}', [ApiController::class, 'medicine']);
Route::get('/doctors', [ApiController::class, 'doctors']);
