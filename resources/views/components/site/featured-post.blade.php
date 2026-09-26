@props(['post'])

<div class="flex border shadow-sm hover:shadow-md rounded-md overflow-hidden h-[450px]">
	<div class="md:w-1/2 h-full">
		<img src="/images/{{ $post->image }}" alt="" class="w-full h-48 md:h-full object-fill">
	</div>

	<div class="flex flex-col md:w-1/2">
		<div class="flex-grow p-4">

			<div class="mb-2">
				<a href="{{ route('blog.categorie', $post->category->slug) }}">
					<x-site.tag :value="$post->category->title" />
				</a>
			</div>

			<a href="{{ route('blog.post', $post->slug) }}">
				<h3 class="mb-2 text-2xl font-bold text-brown-700 hover:text-brown-600 transition-colors">
					{{ $post->title }}
				</h3>
			</a>

			<p class="text-brown-600 text-sm mb-4">{{ $post->created_at->translatedFormat('d \d\e F \d\e Y') }}</p>

			<p class="text-brown-700">
				{{ $post->description }}
			</p>

		</div>

		<div class="px-4 py-3 border-t border-brown-100 flex justify-between text-sm text-brown-700">

			<a href="{{ route('blog.post', $post->slug) }}" class="flex items-center gap-2 hover:gap-3 transition-all">
				<span>Continuar lendo</span>
				<i class="ph-bold ph-arrow-right text-xs"></i>
			</a>

			<button
				class="inline-flex items-center gap-1 px-2 py-1 text-brown-600 hover:text-brown-700 hover:bg-brown-300 rounded-md transition-colors">
				<i class="ph-bold ph-heart text-lg"></i>
				<span>{{ $post->likes }}</span>
			</button>

		</div>
	</div>
</div>
