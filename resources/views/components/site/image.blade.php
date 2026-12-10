@props(['post', 'size' => 'large'])

@php
	$class = 'w-full';

	if ($size === 'small') {
		$class = 'w-full mb-3 h-48';
	}

	if ($size === 'large') {
		$class = 'w-full h-48 object-cover';
	}

	if ($size === 'cover') {
		$class = 'w-full h-full object-cover';
	}
@endphp

<img class="{{ $class }}" src="/images/{{ $post->image }}" alt="Imagem do post" />
