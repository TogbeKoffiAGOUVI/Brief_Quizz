<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
use App\Http\Controllers\{
    AuthController,
    PhaseController,
    ThemeController,
    QuestionController,
    AnswerController,
    ScoreController
};

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::put('/user/{id}', [AuthController::class, 'update']);

Route::apiResource('phases', PhaseController::class);
Route::apiResource('themes', ThemeController::class);
Route::apiResource('questions', QuestionController::class)->except(['update']);
Route::post('/answers', [AnswerController::class, 'store']);
Route::get('/scores/{userId}', [ScoreController::class, 'show']);
