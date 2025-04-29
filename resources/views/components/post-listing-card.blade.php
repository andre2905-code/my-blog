@props(['post'])

<article class="flex flex-col gap-2">
	<x-image :$post />

	<div class="flex flex-col h-full">
		<a href="/posts/{{ $post->slug }}" class="hover:text-brown-700 mb-auto">
			<h3 class="text-2xl my-4 font-medium">{{ $post->title }}</h3>
			<p class="h-24 overflow-hidden text-ellipsis mb-auto">{!! $post->description !!}</p>
		</a>

		<hr />

		<div class="flex justify-between mt-2.5">
			<div>
				<p class="font-medium">{{ $post->user->name }}</p>
				<small>{{ $post->created_at }}</small>
			</div>
			<div class="flex justify-end gap-6">
				<div class="flex items-start gap-1">
					<small>{{ $post->likes }} curtidas</small>
				</div>
				<div class="flex items-start gap-1">
					<small>{{ $post->likes }} Comentários</small>
				</div>
			</div>
		</div>
	</div>
</article>
