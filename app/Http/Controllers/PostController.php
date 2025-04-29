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

	public function show($slug) {
		$post = Post::where('slug', $slug)->firstOrFail();

		// dd($post);

		return view('post.details', [
			'post' => $post
		]);
	}
}
