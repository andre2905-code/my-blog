<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;

class PostController extends Controller
{
	public function index()
	{
		$posts = Post::latest()->take(5)->get();

		return view('site.post.index', [
			'posts' => $posts,
			'categories' => Category::all(),
		]);
	}

	public function show($slug)
	{
		$post = Post::where('slug', $slug)->firstOrFail();

		$relatedPosts = $post->where('category_id', $post->category_id)
			->where('id', '!=', $post->id)
			->latest()
			->take(5)
			->get();

		$comments = $post->comments;

		// dd($post);

		return view('site.post.details', compact('post', 'relatedPosts', 'comments'));
	}

	// Para o painel de administrador
	public function list()
	{
		$posts = Post::all();
		return view('admin.posts.posts-listing', compact('posts'));
	}

	public function create()
	{
		return view('admin.posts.create');
	}

	public function store(Request $request)
	{
		dd($request);
	}
}
