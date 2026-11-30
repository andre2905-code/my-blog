<x-site.layout>

	{{-- Presentation section --}}
	{{-- <div class="flex flex-col justify-center gap-5">
		<img src="https://picsum.photos/seed/picsum/1920/600" alt="">
	</div> --}}

	{{-- Main section of the home page --}}
	<div class="mx-auto w-full max-w-[1400px] px-4 py-12">

		<div class="mb-16 text-center text-brown-700">
			<h1 class="hero-title text-4xl md:text-6xl lg:text-7xl mb-4 font-medium">Diário d'um Peregrino</h1>
			<p class="mx-auto max-w-2xl text-lg text-brown-600 leading-relaxed">Um espaço para compartilhar experiências
				pessoais, reflexões sobre a Palavra de Deus e descobertas no mundo da
				tecnologia.</p>
		</div>

		{{-- Recent posts section --}}
		<div class="mb-12">

			<div class="mb-8">
				<x-site.section-title>Destaque</x-site.section-title>
			</div>

			<x-site.featured-post :post="$posts[0]" />

			<div class="my-16">
				<x-site.section-title>Categorias</x-site.section-title>

				{{-- Lista categorias --}}
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					@foreach ($categories as $category)
						<a href="/categories/{{ $category->slug }}">
							<div class="p-6 border border-brown-200 rounded-lg transition-all duration-200 hover:border-brown-400 hover:shadow-sm">
								<h3 class="text-xl font-medium mb-3 text-brown-700 group-hover:text-brown-800">
									{{ $category->title }}
								</h3>

								<p class="text-brown-600 text-sm leading-relaxed">
									Descrição da categoria
								</p>
							</div>
						</a>
					@endforeach
				</div>
			</div>

			<div class="mb-12">
				<x-site.section-title>Postagens Recentes</x-site.section-title>

				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					@foreach ($posts as $post)
						<x-site.recent-post-card :$post />
					@endforeach
				</div>
			</div>

			{{-- @foreach ($posts as $post)
				<x-site.recent-post-card :$post />
			@endforeach --}}
		</div>
	</div>
	</x-layout>
