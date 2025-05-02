<x-site.layout>
	<div class="mx-60 my-10 flex justify-between">
		<section class="w-[70%]">
			<article >
				<x-site.page-heading>{{ $post->title }}</x-site.page-heading>
				<x-site.image :$post size="large" />
				<div class="space-y-4">{!! $post->content !!}</div>
				<hr class="my-10" />
			</article>

			<section>
				<x-site.page-heading>Deixe seu comentário</x-site.page-heading>

				<form action="/posts/{{ $post->slug }}" method="POST" class="my-4 space-y-3">
					<div>
						<label class="block" for="title">Título</label>
						<input class="border border-gray-300 p-1 text-sm" name="title" id="title"></input>
					</div>

					<div>
						<label class="block" for="content">Comentário</label>
						<textarea class="w-full border border-gray-300 p-1 text-sm min-h-20" name="content" id="content"></textarea>
						<input type="checkbox">
					</div>

					<div class="w-full flex justify-end">
						<button class="bg-brown-900 text-white px-4 py-2">Comentar</button>
					</div>
				</form>

				@foreach ($comments as $comment)
					<div class="flex my-8">
						<div class="w-fit mr-4">
							<img class="w-14 aspect-square" src="/user-image.png" alt="">
						</div>

						<div class="w-full">
							<h3 class="text-md border-b border-gray-400">{{ $comment->title }}</h3>
							<p class="text-sm p-2">{{ $comment->content }}</p>
							<div class="text-sm pl-2 ">~ {{ $comment->user->name }}</div>
						</div>
					</div>
				@endforeach
			</section>
		</section>

		<aside class="space-y-8">
			<h2 class="text-2xl">Postagens relacionadas</h2>
			@foreach ($relatedPosts as $post)
				<div class="w-60">
					<x-site.related-post-card :$post size="small" />
				</div>
			@endforeach
		</aside>
	</div>
</x-layout>
