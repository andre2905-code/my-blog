<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Support\Str;

class Post extends Model
{
	/** @use HasFactory<\Database\Factories\PostFactory> */
	use HasFactory;
	public static function booted()
	{
		static::creating(function ($post) {
			$post->slug = Str::slug($post->title);
		});
	}

	public function admin()
	{
		return $this->belongsTo(Admin::class);
	}

	public function category()
	{
		return $this->belongsTo(Category::class);
	}

	public function comments()
	{
		return $this->hasMany(Comment::class);
	}
}
