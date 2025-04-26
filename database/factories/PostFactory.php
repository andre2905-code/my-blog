<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'user_id' => 1,
			'category_id' => Category::factory(),
			'title' => fake()->sentence(6, true),
			'content' => fake()->text(),
			'description' => fake()->text(255),
			'image' => 'https://picsum.photos/seed/' . rand(0, 100000) . '/500/220',
			'likes' => fake()->numberBetween(0, 100000)
		];
	}
}
