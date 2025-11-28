<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\adminController;
use App\Http\Controllers\HomeController;

Route::get('/',[HomeController::class,'index']);


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

route::get('/home', [adminController::class,'index']);

route::get('/category_page', [adminController::class,'category_page']);

route::post('/add_category', [adminController::class,'add_category']);

route::get('/cat_delete/{id}', [adminController::class,'cat_delete']);

route::get('/edit_category/{id}', [adminController::class,'edit_category']);

route::post('/update_category/{id}', [adminController::class,'update_category']);

route::get('/add_book', [adminController::class,'add_book']);

route::post('/store_book', [adminController::class,'store_book']);

route::get('/show_book', [adminController::class,'show_book']);

route::get('/book_delete/{id}', [adminController::class,'book_delete']);

route::get('/edit_book/{id}', [adminController::class,'edit_book']);

route::post('/update_book/{id}', [adminController::class,'update_book']);

route::get('/borrow_books/{id}', [HomeController::class,'borrow_books']);

route::get('/borrow_request', [adminController::class,'borrow_request']);

route::get('/approve_book/{id}', [adminController::class,'approve_book']);

route::get('/return_book/{id}', [adminController::class,'return_book']);

route::get('/reject_book/{id}', [adminController::class,'reject_book']);

route::get('/book_history', [HomeController::class,'book_history']);

route::get('/explore', [HomeController::class,'explore']);

route::get('/search', [HomeController::class,'search']);