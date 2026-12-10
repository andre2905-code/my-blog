<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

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
            'admin_id' => 1,
            'title' => fake()->sentence(6, true),
            'content' => fake()->text(),
            'description' => fake()->text(255),
            'image' => 'https://picsum.photos/seed/'.fake()->numberBetween(0, 100000).'/1470/980',
            'likes' => fake()->numberBetween(0, 100000),
        ];
    }

    public function withStoredPicsumImage(): static
    {
        return $this->afterMaking(function (Post $post): void {
            $image = Http::timeout(15)->get($post->image)->throw();
            $filename = Str::uuid().'.jpg';
            $directory = public_path('images');

            File::ensureDirectoryExists($directory);

            if (File::put($directory.'/'.$filename, $image->body()) === false) {
                throw new RuntimeException("Failed to save post image to {$directory}/{$filename}");
            }

            $post->image = $filename;
        });
    }
}
