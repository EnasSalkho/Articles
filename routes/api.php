<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('jwt')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::apiResource('articles', ArticleController::class);

Route::get('/articles/{aid}/comments', [CommentController::class, 'index']);
Route::get('/articles/{aid}/comments/{cid}', [CommentController::class, 'show']);
Route::middleware('jwt')->group(function () {
    Route::post('/articles/{aid}/comments', [CommentController::class, 'store']);
    Route::put('/articles/{aid}/comments/{cid}', [CommentController::class, 'update']);
    Route::delete('/articles/{aid}/comments/{cid}', [CommentController::class, 'destroy']);
});
