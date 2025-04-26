<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
	public function index()
	{
		$posts = Post::latest()->take(5)->get();

		return view('post.index', [
			'posts' => $posts,
			'categories' => Category::all()
		]);
	}
}
