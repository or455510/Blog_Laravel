<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

Route::resource('articles', ArticleController::class);
Route::get('/', [ArticleController::class, 'index'])->name('/');

// index
// show
// create
// store
// edit
// update
// destroy



use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::middleware('auth')->group(function(){

Route::get('/dashboard',[DashboardController::class,'index'])
->name('dashboard');

Route::get('/profile',[DashboardController::class,'index'])
->name('profile');

Route::put('/profile',[ProfileController::class,'update'])
->name('profile.update');

});

use App\Http\Controllers\CommentController;

Route::post('/comments', [CommentController::class,'store'])
        ->name('comments.store')
        ->middleware('auth');
