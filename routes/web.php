<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

// Home
Route::get('/', function () {
    return view('home');
})->name('home'); 

// Rooms
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Login Page
Route::get('/login', function () {
    return view('auth.login'); // resources/views/auth/login.blade.php
})->name('login');

// Register Page
Route::get('/register', function () {
    return view('auth.register'); // resources/views/auth/register.blade.php
})->name('register');
