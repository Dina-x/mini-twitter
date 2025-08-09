<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RigisterController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TweetController::class, 'index'])->name('home');

Route::get('/login',[LoginController::class,'create'])->name('login');

Route::get('/register',[RigisterController::class,'create'])->name('register',);

Route::post('/register',[RigisterController::class,'store']);

Route::post('/login',[LoginController::class,'store']);

Route::post('/logout',LogoutController::class)->name('logout');

Route::get('/tweets/{tweet}',[TweetController::class,'view'])->name('tweet.view');
 
Route::post('/tweet/create',[TweetController::class,'store'])->name('tweet.create');

Route::get('/test/{x}/{y}',function($x,$y){
    return $x+$y;
});

Route::post('/tweet/{tweet}/like', [TweetController::class, 'like'])->name('tweet.like');
