@props(['label', 'name'])

@php
	$defaults = [
		'type' => 'text',
		'id' => $name,
		'name' => $name,
		'class' => 'text-black text-sm py-2 px-2 rounded-sm h-9 border',
		'value' => old($name)
	]
@endphp

<x-admin.forms.field :$label :$name >
	<input {{ $attributes($defaults) }} >
</x-admin.forms.field>
