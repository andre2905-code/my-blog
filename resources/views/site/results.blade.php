<x-site.layout>
	{{-- <h1>Results for {{ $category->title }}</h1> --}}

	<section class="mx-60 my-10 space-y-10">
		<x-site.page-heading>{{ $category->title }}</x-site.page-heading>

		<div class="grid grid-cols-3 gap-12">
			@foreach ($posts as $post)
				<x-site.post-listing-card :$post />
			@endforeach
		</div>
	</section>

</x-site.layout>
