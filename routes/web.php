<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::post('/dashboard', [App\Http\Controllers\AuthController::class, 'dashboard']);
