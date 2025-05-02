@props(['post', 'size' => 'large'])

@php
	$titleFontSize = 'text-2xl';
	$textFontSize = 'text-normal';

	if ($size === 'small') {
		$titleFontSize = 'text-lg';
		$textFontSize = 'text-sm';
	}
@endphp

<article class="flex flex-col gap-2">
	<x-site.image :$post size="{{ $size }}" />

	<div class="flex flex-col h-full">
		<a href="/posts/{{ $post->slug }}" class="hover:text-brown-700 mb-auto">
			<h3 class="my-4 font-medium {{ $titleFontSize }}">{{ $post->title }}</h3>

			@if ($size !== 'small')
				<p class="h-24 overflow-hidden text-ellipsis">{!! $post->description !!}</p>
			@endif
		</a>

		<hr />

		<div class="flex justify-between mt-2.5">
			<div>
				<p class="font-medium">{{ $post->user->name }}</p>
				<small>{{ $post->created_at }}</small>
			</div>

			@if ($size !== 'small')
				<div class="flex justify-end gap-6">
					<div class="flex items-start gap-1">
						<small>{{ $post->likes }} curtidas</small>
					</div>
					<div class="flex items-start gap-1">
						<small>{{ $post->likes }} Comentários</small>
					</div>
				</div>
			@endif
		</div>
	</div>
</article>
