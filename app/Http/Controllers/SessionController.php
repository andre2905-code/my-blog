<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
	public function create()
	{
		return view('site.auth.login');
	}
	public function store(Request $request)
	{
		$attributes = $request->validate([
			'email' => ['required', 'email'],
			'password' => ['required']
		]);

		if (!Auth::attempt($attributes)) {
			throw ValidationException::withMessages([
				'email' => 'Email ou senha incorretos!'
			]);
		}

		request()->session()->regenerate();

		return redirect('/');
	}
	public function destroy()
	{
		Auth::logout();

		return redirect('/');
	}
}
