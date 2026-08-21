<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
// use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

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

	public function show(string $slug)
	{
		$post = Post::where('slug', $slug)->firstOrFail();
		$relatedPosts = $post->where('category_id', $post->category_id)
			->where('id', '!=', $post->id)
			->latest()
			->take(5)
			->get(); // comentario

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
		return view('admin.posts.create', [
			'categories' => Category::all(),
		]);
	}

	public function store(Request $request)
	{
		// dd($request);

		$payload = $request->validate([
			'title' => 'required',
			'content' => 'required',
			'category_id' => 'required|exists:categories,id',
			'image' => 'nullable|image|mimes:jpeg,png,jpg'
		]);

		$post = new Post();

		$post->title = $request->input('title');
		$post->content = $request->input('content');
		$post->category_id = $request->input('category_id');
		$post->admin_id = $request->user()->id;
		$post->likes = 0;

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$imageName = time() . '_' . $image->getClientOriginalName();
			$image->move(public_path('images'), $imageName);
			$post->image = $imageName;
		}

		$success = $post->save();

		if ($success) {
			return redirect()->route('admin.posts.list')->with('success', 'Post criado com sucesso!');
		} else {
			return back()->with('error', 'Ocorreu um erro ao criar o post. Tente novamente.');
		}

		// dd($request);
	}

	public function edit(Post $post)
	{
		$categories = Category::all();

		return view('admin.posts.edit', [
			'post' => $post,
			'categories' => $categories,
		]);
	}

	public function update(int $id, Request $request)
	{
		$payload = $request->validate([
			'title' => 'required',
			'content' => 'required',
			'category_id' => 'required|exists:categories,id',
			'image' => 'nullable|image|mimes:jpeg,png,jpg'
		]);

		$post = Post::findOrFail($id);

		if ($request->input('title') !== $post->title) {
			$post->title = $request->input('title');
		}

		if ($request->input('content') !== $post->content) {
			$post->content = $request->input('content');
		}

		if ($request->input('category_id') !== $post->category_id) {
			$post->category_id = $request->input('category_id');
		}

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$imageName = time() . '_' . $image->getClientOriginalName();
			$image->move(public_path('images'), $imageName);
			$post->image = $imageName;
		}

		$success = $post->save();

		if ($success) {
			return redirect()->route('admin.posts.list')->with('success', 'Post atualizado com sucesso!');
		} else {
			return back()->with('error', 'Ocorreu um erro ao atualizar o post. Tente novamente.');
		}
	}
}
