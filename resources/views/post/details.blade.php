<x-layout>
	<section class="mx-60 my-10 space-y-10 flex">
		<article class="w-[70%]">
			<x-page-heading>{{ $post->title }}</x-page-heading>

			<x-image :$post />

			<div class="space-y-4">{!! $post->content !!}</div>
		</article>

		<aside>ASIDE</aside>
	</section>

</x-layout>

