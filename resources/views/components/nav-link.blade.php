@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'text-blue-500' : 'text-black' }} rounded-md px-3 py-2 text-sm font-medium">{{ $slot }}</a>
