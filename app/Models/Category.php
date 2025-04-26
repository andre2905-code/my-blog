<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
	/** @use HasFactory<\Database\Factories\CategoryFactory> */
	use HasFactory;

	public static function booted() {
		static::creating(function ($category) {
			$category->slug = Str::slug($category->title);
		});
	}

	public function posts() {
		return $this->hasMany(Post::class);
	}
}
