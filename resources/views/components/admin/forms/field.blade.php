@props(['label', 'name'])


	<div class="w-full flex flex-col gap-2 my-4">
		@if ($label)
			<x-admin.forms.label :$name :$label />
		@endif
		{{ $slot }}

		{{-- <x-forms.error :error="$errors->first($name)" /> --}}
	</div>
