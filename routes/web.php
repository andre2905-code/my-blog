<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index']);

Route::middleware('guest')->group(function () {
	Route::get('cadastro', [RegisteredUserController::class, 'create']);
	Route::post('cadastro', [RegisteredUserController::class, 'store']);

	Route::get('login', [SessionController::class, 'create']);
	Route::post('login', [SessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
	Route::delete('/logout', [SessionController::class, 'destroy']);
});

Route::get('/categories/{slug}', [CategoryController::class, 'show']);

Route::get('/posts/{slug}', [PostController::class, 'show']);

// Painel de administrador
Route::get('/sistema', function () {
	return view('admin.dashboard');
});

Route::get('/sistema/posts', [PostController::class, 'list']);
Route::get('/sistema/posts/categorias', [CategoryController::class, 'list']);
Route::get('/sistema/posts/comentarios', [CommentController::class, 'show']);
Route::get('/sistema/usuarios', [RegisteredUserController::class, 'show']);

Route::get('/sistema/posts/criar', [PostController::class, 'create']);
Route::post('/sistema/posts/criar', [PostController::class, 'create']);
