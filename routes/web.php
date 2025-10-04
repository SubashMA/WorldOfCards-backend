<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScoreController;

Route::post('/api/scores', [ScoreController::class, 'store']);  // API endpoint for frontend
Route::get('/scores', [ScoreController::class, 'index']);  // Backend view route

Route::get('/', function () {
    return view('welcome');
});
