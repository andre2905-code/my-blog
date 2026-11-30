<?php

use App\Http\Controllers\AdminRegisteredUserController;
use App\Http\Controllers\AdminSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
// use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('/')->name('blog.')->group(function () {

	Route::get('/', [PostController::class, 'index'])->name('home');

	Route::get('/posts/{slug}', [PostController::class, 'show'])->name('post');
	Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categorie');

	Route::middleware('guest')->group(function () {
		Route::get('cadastro', [RegisteredUserController::class, 'create'])->name('register');
		Route::post('cadastro', [RegisteredUserController::class, 'store'])->name('register.store');

		Route::get('login', [SessionController::class, 'create'])->name('login');
		Route::post('login', [SessionController::class, 'store'])->name('login.store');
	});

	Route::middleware('auth')->group(function () {
		Route::delete('/logout', [SessionController::class, 'destroy']);

		Route::name('profile.')->group(function () {
			Route::get('/perfil', [RegisteredUserController::class, 'show'])->name('show');
		});

		Route::name('comments.')->group(function () {
			Route::post('/posts/{post}/comentarios', [CommentController::class, 'store'])->name('store');
		});
	});
});


// Admin routes
Route::prefix('sistema')->name('admin.')->group(function () {
	Route::middleware('guest:admin')->group(function () {
		// Admin login route
		Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
		Route::post('/login', [AdminSessionController::class, 'store'])->name('login.store');

		// Admin register route
		// Route::get('cadastro', [AdminRegisteredUserController::class, 'create'])->name('register');
		// Route::post('cadastro', [AdminRegisteredUserController::class, 'store'])->name('register.store');
	});

	Route::middleware('auth:admin')->group(function () {
		Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');

		Route::delete('logout', [AdminSessionController::class, 'destroy'])->name('logout');

		Route::name('posts.')->group(function () {
			Route::get('/posts', [PostController::class, 'list'])->name('list');
			Route::get('/posts/criar', [PostController::class, 'create'])->name('create');
			Route::post('/posts/criar', [PostController::class, 'store'])->name('store');

			Route::get("/posts/editar/{post}", [PostController::class, 'edit'])->name('edit');
			Route::post("/posts/editar/{id}", [PostController::class, 'update'])->name('update');

			Route::delete("/posts/deletar/{id}", [PostController::class, 'destroy'])->name('destroy');
		});

		Route::name('categories.')->group(function () {
			Route::get('/categorias', [CategoryController::class, 'list'])->name('list');
		});

		Route::name('comments.')->group(function () {
			Route::get('/comentarios', [CommentController::class, 'index'])->name('list');
		});

		Route::get('/usuarios', [RegisteredUserController::class, 'index']);
	});
});
