<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::factory(3)->create();

        $posts = Post::factory(10)->withStoredPicsumImage()->create([
            'category_id' => function () use ($categories) {
                return $categories->random()->id;
            },
        ]);

        Comment::factory(50)->create([
            'post_id' => function () use ($posts) {
                return $posts->random()->id;
            },
        ]);
    }
}
