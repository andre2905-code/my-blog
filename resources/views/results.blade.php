<x-layout>
	{{-- <h1>Results for {{ $category->title }}</h1> --}}

	<section class="mx-60 my-10 space-y-10">
		<x-page-heading>{{ $category->title }}</x-page-heading>

		<div class="grid grid-cols-3 gap-12">
			@foreach ($posts as $post)
				<x-post-listing-card :$post />
			@endforeach
		</div>
	</section>

</x-layout>
