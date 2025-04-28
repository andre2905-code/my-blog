@props(['post'])

<article class="flex flex-col gap-2 mb-[66px]">
	<x-image :$post />

	<div>
		<a href="post/{{ $post->id }}" class="hover:text-brown-700">
			<h3 class="text-2xl my-4 font-medium">{{ $post->title }}</h3>
			<p class="h-24 overflow-hidden text-ellipsis mb-2">{!! $post->description !!}</p>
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
