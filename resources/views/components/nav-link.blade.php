@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'text-[#563B27] underline' : 'text-black' }} rounded-md px-3 py-2 text-2sm font-medium">{{ $slot }}</a>
