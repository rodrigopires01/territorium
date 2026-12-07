<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Root
Route::get('/', function () {return view('welcome');});


Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

Route::get('/user_page', function () {return view('users.user_page');})->name('user.page');
Route::get('/editor_page', function () {return view('users.editor_page');})->name('editor.page');
Route::get('/admin_page', function () {return view('users.admin_page');})->name('admin.page');

Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [UserController::class, 'update'])->name('profile.update');

Route::get('/create_map', function () {return view('create_map');})->name('create_map');

Route::get('/about', function () {return view('about');});

Route::get('/contacts', function () {return view('contacts');});

Route::view('/crud_forais', 'cruds.crud_forais')->name('editor.forais.create');
Route::view('/crud_localities', 'cruds.crud_localities')->name('editor.localidades.create');
Route::view('/crud_issuers', 'cruds.crud_issuers')->name('editor.emissores.create');
