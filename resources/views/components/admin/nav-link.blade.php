@props(['active' => false])

@php
	$class = "text-brown-900 bg-brown-200 shadow-lg";

	if (!$active) {
		$class = "text-inherit hover:text-brown-200";
	}
@endphp

<a {{ $attributes }} class="{{ $class }} rounded text-sm font-medium transition-all flex items-center py-1 px-2">{{ $slot }}</a>
