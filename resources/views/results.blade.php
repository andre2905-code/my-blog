<x-layout>
	<h1>Results for {{ $category->title }}</h1>

	@foreach ($posts as $post)
		<p>{{ $post->title }}</p>

	@endforeach
</x-layout>
