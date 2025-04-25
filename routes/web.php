<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Models\Post;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index']);

// Route::get('posts', function () {
// 	return view('posts');
// });


Route::middleware('guest')->group(function () {
	Route::get('cadastro', [RegisteredUserController::class, 'create']);
	Route::post('cadastro', [RegisteredUserController::class, 'store']);

	Route::get('login', [SessionController::class, 'create']);
	Route::post('login', [SessionController::class, 'store']);
});

Route::delete('/logout', [SessionController::class, 'destroy']);

// Route::get('posts/tecnologia', function () {
// 	return view('categories.technologies');
// });
