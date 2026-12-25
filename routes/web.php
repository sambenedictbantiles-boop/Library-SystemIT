<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

Route::middleware('auth')->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.create');
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])
        ->name('books.update');
});

Route::get('/books/{book}', [BookController::class, 'show'])
    ->name('books.show');

Route::delete('/books/{book}', [BookController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('books.destroy');
