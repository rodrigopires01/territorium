<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Root
Route::get('/', function () {return view('welcome');});


Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');


Route::get('/perfil', function () {return view('auth.perfil');});

Route::get('/create_map', function () {return view('layouts.create_map');})->name('create_map');

Route::get('/about', function () {return view('layouts.about');});

Route::get('/contacts', function () {return view('layouts.contacts');});
