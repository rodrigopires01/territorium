<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ForalController;
use App\Http\Controllers\IssuerController;
use App\Http\Controllers\LocalityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\ForalApiController;
use App\Models\Download;
use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use Illuminate\Support\Facades\Route;

// Páginas públicas
Route::get('/', function () {
    return view('welcome', [
        'totalForais'      => Foral::count(),
        'totalLocalidades' => Locality::count(),
        'totalEmissores'   => Issuer::count(),
        'totalMapas'       => Download::where('resource_type', 'image_hd')->count(),
    ]);
});

Route::get('/about', function () {return view('about');});

Route::get('/contacts', function () {return view('contacts');});

// Autenticação
if (config('app.registration_enabled')) {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
} else {
    Route::match(['get', 'post'], '/register', fn () => abort(403, 'O registo de novas contas encontra-se temporariamente encerrado.'));
}

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

// Rotas autenticadas
Route::middleware(['auth'])->group(function () {
    // Áreas pessoais e perfil
    Route::get('/user_page', [UserController::class, 'userPage'])->name('user.page');
    Route::get('/editor_page', [ForalController::class, 'editorPage'])->name('editor.page');
    Route::get('/admin_page', [UserController::class, 'adminPage'])->name('admin.page');
    Route::put('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.role');

    Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');

    // Gerador de mapas e registo de downloads
    Route::get('/create_map', function () {return view('create_map');})->name('create_map');
    Route::post('/downloads', [DownloadController::class, 'store'])->name('downloads.store');

    // API Forais (produz json para create_map)
    Route::get('/api/forais', [ForalApiController::class, 'index'])->name('api.forais');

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
