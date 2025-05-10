<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
  public function show() {
		$comments = Comment::all();

		return view('admin.posts.comments-listing', compact('comments'));
	}
}
