@props(['post'])

<article class="rounded-lg border bg-card text-card-foreground shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300 h-full">
	<x-site.image :$post />

	<div class="flex flex-col w-full">
		<div class="flex-grow p-4">
			<a href="/posts/{{ $post->slug  }}">
				<h3 class="text-xl font-bold mb-2 text-brown-800 hover:text-brown-600 transition-colors">{{ $post->title }}</h3>
			</a>
			<p class="text-brown-600 text-sm mb-2">{{ $post->created_at }}</p>
			<p class="text-brown-700">{!! $post->description !!}</p>
		</div>

		<div class="p-6 px-4 py-3 border-t border-brown-100 flex justify-between items-center">
			<a class="text-brown-600 hover:text-brown-800 font-medium text-sm" href="/posts/{{ $post->slug  }}">
				Continuar lendo <i class="ph-bold ph-arrow-right text-xs"></i>
			</a>

			<button class="inline-flex items-center justify-center whitespace-nowrap rounded-md font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 hover:bg-brown-400 gap-2 text-sm px-2 py-1 h-auto text-brown-600 hover:text-brown-700">
				<i class="ph-bold ph-heart"></i>

				<span>{{ $post->likes }}</span>
			</button>
		</div>
	</div>
</article>
