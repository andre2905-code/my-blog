@props(['post'])

<article class="flex flex-col gap-2">
	<a href="/posts/{{ $post->slug }}" class="hover:text-brown-700 mb-auto">
		<x-site.image :$post size="small" />

		<div class="flex flex-col h-full">
			<h3 class="text-lg font-medium">{{ $post->title }}</h3>

			<div class="flex justify-between">
				<p class="font-medium">{{ $post->admin->name }}</p>
				<span>{{ $post->created_at->translatedFormat('d \d\e F \d\e Y') }}</span>
			</div>
		</div>
	</a>
</article>
