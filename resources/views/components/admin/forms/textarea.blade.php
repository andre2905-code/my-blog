@props(['label', 'name'])

@php
	$defaults = [
		'id' => $name,
		'name' => $name,
		'class' => "text-black text-sm py-2 px-3 rounded-sm h-9 border focus:border-brown-300 transition-color duration-75",
		'value' => old($name)
	];
@endphp

<x-admin.forms.field :$label :$name>
	<textarea rows="6" {{ $attributes($defaults) }}></textarea>
</x-admin.forms.field>
