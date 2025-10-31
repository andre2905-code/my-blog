<x-site.layout>
	{{-- <h1>Results for {{ $category->title }}</h1> --}}
	<div class="py-12 bg-emerald-50">
		<div class="container mx-auto px-4">
			<h1 class="text-3xl md:text-4xl font-bold mb-4 text-brown-700">{{ $category->title }}</h1>
			<p class="text-brown-600 max-w-3xl">Novidades, dicas e reflexões sobre o mundo de tecnologia e como ela afeta nossas vidas.</p>
		</div>
	</div>
	<section class="container mx-auto px-4 py-8">
		@if(count($posts) > 0)
			<div class="mb-12">
				<x-site.section-title>Todos os posts em {{ $category->title }}</x-site.section-title>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					@foreach ($posts as $post)
						<x-site.recent-post-card :$post />
					@endforeach
				</div>
			</div>
		@else
			<div class="text-center py-12">
				<div class="text-2xl font-bold mb-4 text-brown-700">Nenhum post encontrado</div>
				<p class="text-brown-600 mb-8">Ainda não temos artigos nesta categoria. Volte em breve para novidades!</p>
				<a href="/" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-brown-700 text-white hover:bg-brown-600 h-10 px-4 py-2">
				Voltar para a página inicial
				<a>
			</div>
		@endif
	</section>

</x-site.layout>
