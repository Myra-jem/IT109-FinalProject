<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TransactionController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Middleware protects routes for authenticated librarian
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('members', MemberController::class);
    Route::apiResource('books', BookController::class);

    Route::get('transactions', [TransactionController::class, 'index']);
    Route::post('borrow', [TransactionController::class, 'borrow']);
    Route::post('return/{id}', [TransactionController::class, 'returnBook']);
});
