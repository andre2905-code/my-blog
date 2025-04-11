<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return view('home');
});

Route::get('posts', function () {
	return view('posts');
});

Route::get('post/{id}', function () {
	return view('post');
});

Route::get('login', function () {
	return view('login');
});

Route::get('cadastro', function () {
	return view('register');
});

Route::get('posts/tecnologia', function () {
	return view('categories.technologies');
});
