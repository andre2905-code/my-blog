<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return view('home');
});

Route::get('posts', function () {
	return view('posts');
});

Route::get('post', function () {
	return view('post');
});

Route::get('login', function () {
	dd('Login page');
});

Route::get('cadastro', function () {
	dd('Register page');
});
