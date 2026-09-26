<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
	public function index()
	{
		$comments = Comment::all();

		return view('admin.posts.comments-listing', compact('comments'));
	}

	public function store(Request $request, Post $post)
	{
		$request->validate([
			'title' => ['required', 'string', 'max:255'],
			'comment' => ['required_without:content', 'nullable', 'string', 'max:1000'],
		]);

		$commentText = trim((string) $request->input('content', $request->input('comment')));

		if ($commentText === '') {
			if ($request->expectsJson()) {
				return response()->json(['message' => 'O comentário é obrigatório.'], 422);
			}

			return redirect()->back()->with('error', 'O comentário é obrigatório.');
		}

		$comment = new Comment();
		$comment->title = $request->input('title');
		$comment->content = $commentText;
		$comment->post_id = $post->id;
		$comment->user_id = auth()->id();

		$success = $comment->save();

		if (!$success) {
			if ($request->expectsJson()) {
				return response()->json(['message' => 'Ocorreu um erro ao adicionar o comentário. Por favor, tente novamente.'], 500);
			}

			return redirect()->back()->with('error', 'Ocorreu um erro ao adicionar o comentário. Por favor, tente novamente.');
		}

		if ($request->expectsJson()) {
			return response()->json([
				'message' => 'Comentário adicionado com sucesso!',
				'comment' => [
					'title' => $comment->title,
					'body' => $comment->content,
				],
			], 201);
		}

		return redirect()->back()->with('success', 'Comentário adicionado com sucesso!');
	}
}
