<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
	public function show($slug)
	{
		$category = Category::where('slug', $slug)->firstOrFail();

		// dd($category);

		$posts = $category->posts;

		// dd($posts);

		return view('site.results', compact('category', 'posts'));
	}

	public function list() {
		$categories = Category::all();

		return view('admin.posts.categories', compact('categories'));
	}
}
