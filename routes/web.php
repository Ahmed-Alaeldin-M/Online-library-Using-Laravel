<?php

use App\Http\Controllers\loginController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\BookController;
use App\Models\Book as Book;
use App\Models\BorrowedBooks;
use App\Http\Controllers\BorrowedBooksController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function ()   {
    return redirect('/Books');
});
Route::view('/About',"About");
Route::get('/register',[registerController::class,'create']);
Route::post('/register',[registerController::class,'store']);
Route::post('/logout',[registerController::class,'destroy']);


Route::get('/login',[loginController::class,'create']);
Route::post('/login',[loginController::class,'store']);

Route::resource(
    "Books",App\Http\Controllers\BookController::class
)->except(['index','show'])->middleware('auth')->middleware('can:isAdmin');
Route::resource(
    "Books",App\Http\Controllers\BookController::class
)->only(['index','show']);

Route::get('/MyBooks',[BorrowedBooksController::class,'index']);
Route::post('/MyBooks',[BorrowedBooksController::class,'store']);

Route::get("/search",[App\Http\Controllers\BookController::class,'search']);