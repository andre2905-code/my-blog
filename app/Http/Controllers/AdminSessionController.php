<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminSessionController extends Controller
{
	public function create()
	{
		return view('admin.auth.login');
	}

	public function store(Request $request)
	{
		$attributes = $request->validate([
			'email' => ['required', 'email'],
			'password' => ['required'],
		]);

		if (!Auth::guard('admin')->attempt($attributes)) {
			throw ValidationException::withMessages([
				'email' => 'Email ou senha incorretos!'
			]);
		}

		request()->session()->regenerate();

		return redirect()->route('admin.dashboard');
	}

	public function destroy(Request $request)
	{
		Auth::guard('admin')->logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return redirect()->route('admin.login');
	}
}
