@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'text-[#573C27]' : 'text-inherit' }} rounded-md px-3 py-2 text-2sm font-medium">{{ $slot }}</a>
