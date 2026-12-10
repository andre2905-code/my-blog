<?php

use App\Models\Post;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

it('stores Picsum images locally when requested by the factory', function () {
    $publicPath = sys_get_temp_dir().'/'.Str::uuid();
    File::ensureDirectoryExists($publicPath);
    $this->app->usePublicPath($publicPath);

    Http::fake([
        'picsum.photos/*' => Http::response('fake-image-bytes', 200, ['Content-Type' => 'image/jpeg']),
    ]);

    try {
        $post = Post::factory()->withStoredPicsumImage()->make();
        $imagePath = public_path('images/'.$post->image);

        expect($post->image)->toEndWith('.jpg')
            ->and(File::get($imagePath))->toBe('fake-image-bytes');

        Http::assertSent(fn (Request $request) => str_starts_with($request->url(), 'https://picsum.photos/seed/'));
    } finally {
        File::deleteDirectory($publicPath);
    }
});
