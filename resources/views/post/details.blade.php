<x-layout>
	<section class="mx-60 my-10 flex justify-between">
		<article class="w-[70%]">
			<x-page-heading>{{ $post->title }}</x-page-heading>

			<x-image :$post size="large" />

			<div class="space-y-4">{!! $post->content !!}</div>
		</article>

		<aside class="space-y-8">
			<h2 class="text-2xl">Postagens relacionadas</h2>

			@foreach ($relatedPosts as $post)
				<div class="w-60">
					<x-related-post-card :$post size="small" />
				</div>
			@endforeach
		</aside>
	</section>

</x-layout>

