<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ForalController;
use App\Http\Controllers\IssuerController;
use App\Http\Controllers\LocalityController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Root
Route::get('/', function () {return view('welcome');});

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

Route::get('/editor_page', function () {return view('users.editor_page');})->name('editor.page');

Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [UserController::class, 'update'])->name('profile.update');

Route::get('/create_map', function () {return view('create_map');})->name('create_map');

Route::get('/about', function () {return view('about');});

Route::get('/contacts', function () {return view('contacts');});

Route::middleware(['auth'])->group(function () {
    // Área do Administrador
    Route::get('/admin_page', [UserController::class, 'adminPage'])->name('admin.page');
    Route::put('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.role');

    // Área Pessoal do Utilizador
    Route::get('/user_page', [UserController::class, 'userPage'])->name('user.page');
    // Área Pessoal do Editor
    Route::get('/editor_page', [ForalController::class, 'editorPage'])->name('editor.page');

// CRUD Forais
    Route::get('/crud_forais', [ForalController::class, 'create'])->name('editor.forais.create');
    Route::post('/crud_forais', [ForalController::class, 'store'])->name('editor.forais.store');
    Route::get('/crud_forais/{foral}/edit', [ForalController::class, 'edit'])->name('editor.forais.edit');
    Route::put('/crud_forais/{foral}', [ForalController::class, 'update'])->name('editor.forais.update');
    Route::get('/crud_forais/{foral}/delete', [ForalController::class, 'delete'])->name('editor.forais.delete');
    Route::delete('/crud_forais/{foral}', [ForalController::class, 'destroy'])->name('editor.forais.destroy');

    // CRUD Localidades
    Route::get('/crud_localities', [LocalityController::class, 'create'])->name('editor.localidades.create');
    Route::post('/crud_localities', [LocalityController::class, 'store'])->name('editor.localidades.store');
    Route::get('/crud_localities/{locality}/edit', [LocalityController::class, 'edit'])->name('editor.localidades.edit');
    Route::put('/crud_localities/{locality}', [LocalityController::class, 'update'])->name('editor.localidades.update');
    Route::get('/crud_localities/{locality}/delete', [LocalityController::class, 'delete'])->name('editor.localidades.delete');
    Route::delete('/crud_localities/{locality}', [LocalityController::class, 'destroy'])->name('editor.localidades.destroy');

    // CRUD Emissores
    Route::get('/crud_issuers', [IssuerController::class, 'create'])->name('editor.emissores.create');
    Route::post('/crud_issuers', [IssuerController::class, 'store'])->name('editor.emissores.store');
    Route::get('/crud_issuers/{issuer}/edit', [IssuerController::class, 'edit'])->name('editor.emissores.edit');
    Route::put('/crud_issuers/{issuer}', [IssuerController::class, 'update'])->name('editor.emissores.update');
    Route::get('/crud_issuers/{issuer}/delete', [IssuerController::class, 'delete'])->name('editor.emissores.delete');
    Route::delete('/crud_issuers/{issuer}', [IssuerController::class, 'destroy'])->name('editor.emissores.destroy');
});
