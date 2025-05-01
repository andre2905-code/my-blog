@props(['post', 'size' => 'large'])

@php
	$class = 'w-full';

	if ($size === 'small') {
		$class = 'w-full mb-3';
	}

	if ($size === 'large') {
		$class = 'w-full my-6';
	}
@endphp

<img class="{{ $class }}" src="{{ $post->image }}" alt="Imagem do post" />
