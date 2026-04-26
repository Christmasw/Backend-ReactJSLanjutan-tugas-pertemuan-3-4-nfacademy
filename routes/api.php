<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;

Route::apiResource('authors', AuthorController::class);
Route::apiResource('genres', GenreController::class);