@props(['label', 'name'])

@php
	$defaults = [
		'id' => $name,
		'name' => $name,
		'class' => "text-black text-sm py-2 px-3 rounded-sm h-9 border",
		'value' => old($name)
	];
@endphp

<x-admin.forms.field :$label :$name >
	<input {{ $attributes($defaults) }} required />
</x-admin.forms.field>
