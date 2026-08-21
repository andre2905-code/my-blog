<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Post::factory(10)->create();
		$categories = Category::factory(3)->create();

		Post::factory(10)->create([
			'category_id' => function () use ($categories) {
				return $categories->random()->id;
			}
		]);

		Comment::factory(50)->create([
			'post_id' => function () use ($categories) {
				return Post::all()->random()->id;
			}
		]);
	}
}
