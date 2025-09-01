<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::view('register', 'register')->name('register');

// Route::post('registerSave', [UserController::class, 'register'])->name('registerSave');

Route::get('/', [UserController::class, 'loginPage'])->name('home');

Route::post('/login', [UserController::class, 'login'])->name('login');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Route::get('/dashboard', [UserController::class, 'dashboardPage'])
// ->name('dashboard');

Route::resource('books', BookController::class)->middleware('auth');

Route::put('books/{id}', [BookController::class, 'update'])
->middleware('can:update, delete');

Route::put('books/{id}', [BookController::class, 'update'])
->can('update, delete');

// Route::get('/dashboard', [UserController::class, 'dashboardPage'])
// ->name('dashboard')->can('isAdmin');

// Route::get('/dashboard', [UserController::class, 'dashboardPage'])
// ->name('dashboard')->middleware('can:isAdmin');

// Route::get('/profile/{id}', [UserController::class, 'viewProfile'])->name('profile.show');

// Route::get('/post/{id}', [UserController::class, 'viewPost'])->name('post.show');

// Route::get('/single-post/{id}', [UserController::class, 'updatePost'])->name('update.post');

// Route::get('/delete-post/{id}', [UserController::class, 'deletePost'])->name('delete.post');




