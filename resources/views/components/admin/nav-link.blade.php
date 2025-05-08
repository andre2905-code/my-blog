@props(['active' => false])

@php
	$class = "text-brown-900";

	if (!$active) {
		$class = "text-inherit";
	}
@endphp

<a {{ $attributes }} class="{{ $class }} rounded-md text-sm font-medium hover:text-brown-900 transition-colors flex items-center">{{ $slot }}</a>
