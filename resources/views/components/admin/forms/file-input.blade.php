@props(['label', 'name'])

@php
	$defaults = [
		'type' => 'file',
		'id' => $name,
		'name' => $name,
		'class' => "text-black text-sm rounded-sm px-2 py-3 flex border bg-clip-padding appearance-none",
		'value' => old($name),
		'accept' => '.jpg, .jpeg, .png, .webp'
	];
@endphp

<x-admin.forms.field :$label :$name>
	<input {{ $attributes($defaults) }} required>
</x-admin.forms.field>
