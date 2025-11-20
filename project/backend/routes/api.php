<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\AdminController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/books', [BookController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/reading-list', [ReaderController::class, 'getReadingList']);
    Route::post('/books/{book}/add-to-reading-list', [ReaderController::class, 'addToReadingList']);
    Route::delete('/books/{book}/remove-from-reading-list', [ReaderController::class, 'removeFromReadingList']);
    Route::post('/books/{book}/rent', [ReaderController::class, 'rentBook']);
    Route::get('/rental-history', [ReaderController::class, 'getRentalHistory']);

    Route::post('/books', [AdminController::class, 'addBook']);
    Route::patch('/books/{book}', [AdminController::class, 'updateBook']);
    Route::delete('/books/{book}', [AdminController::class, 'deleteBook']);
    Route::get('/admin/books', [AdminController::class, 'getAllBooks']);
    Route::get('/admin/stats', [AdminController::class, 'getStats']);

    Route::get('/users/blocked', [AdminController::class, 'getBlockedUsers']);
    Route::get('/users/{user}', [AdminController::class, 'getUserInfo']);
    Route::post('/users/{user}/block', [AdminController::class, 'blockUser']);
    Route::post('/users/{user}/unblock', [AdminController::class, 'unblockUser']);

});
