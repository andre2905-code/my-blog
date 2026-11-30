<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
	public function create()
	{
		return view('site.auth.register');
	}

	public function store(Request $request)
	{
		$attributes = $request->validate([
			'name' => ['required'],
			'email' => ['required', 'email', 'unique:users,email'],
			'password' => ['required', Password::min(6)],
			// 'image' => ['required']
		]);

		// dd($attributes);

		$user = User::create($attributes);

		Auth::login($user);

		return redirect('/');
	}

	public function index()
	{
		$users = User::all();

		return view('users.common-users-listing', compact('users'));
	}

	public function show()
	{
		$user = Auth::user();

		return view('site.auth.profile', compact('user'));
	}
}
