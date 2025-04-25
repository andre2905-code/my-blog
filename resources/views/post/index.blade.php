<x-layout>

	{{-- Presentation section --}}
	<div class="flex flex-col justify-center gap-5">
		<img src="https://picsum.photos/seed/picsum/1920/600" alt="">
	</div>

	{{-- Main section of the home page --}}
	<div class="mx-96 my-8 flex gap-16">

		{{-- Recent posts section --}}
		<section class="w-[70%]">

			<div class="mb-8">
				<h2 class="text-3xl font-bold text-brown-900">Posts mais recentes</h2>
			</div>

			@foreach ($posts as $post)
				<article class="flex flex-col gap-2 mb-[66px]">
					<div>
						{{-- https://picsum.photos/seed/{{ rand(0, 100000) }}/500/220 --}}
						<img src="{{ $post->image }}" alt="Imagem do post" class="w-full">
					</div>

					<div class="">
						<a href="post/{{ $post->id }}">
							<h3 class="text-2xl my-4 font-medium">{{ $post->title }}</h3>
							<p class="h-24 overflow-hidden text-ellipsis mb-2">{!! $post->description !!}</p>
						</a>

						<hr />

						<div class="flex justify-between mt-2.5">
							<div class="flex ">
								<div>
									<p class="font-medium">{{ $post->user->name }}</p>
									<small>{{ date($post->created_at) }}</small>
								</div>
							</div>
							<div class="flex justify-end gap-6">
								<div class="flex items-start gap-1">
									<small>{{ $post->likes }} curtidas</small>
								</div>
								<div class="flex items-start gap-1">
									<small>{{ $post->likes }} Comentários</small>
								</div>
							</div>
						</div>
					</div>
				</article>
			@endforeach



		</section>

		{{-- Aside section --}}
		<aside class="w-[30%] bg-[#FFD1AE] h-fit py-3">
			{{-- <h2 class="text-3xl font-bold text-white">Sobre o autor</h2> --}}
			<div class="w-fit mx-auto my-6">
				<img
					src="https://media.gettyimages.com/id/1410538853/pt/foto/young-man-in-the-public-park.jpg?s=612x612&w=gi&k=20&c=F2rYTImwWNoeMXiH71vEVoTF2nQKLAx9LNgIWa6o1fM="
					alt="Foto do autor" class="w-20 rounded-full aspect-square object-cover">
			</div>

			<div class="w-[75%] mx-auto text-sm font-medium">
				<p class="mb-5 text-sm/5.5">Olá, pessoal! </p>
				<p class="mb-5 text-sm/5.5">Sou André, autor do [nome do blog]. Sou um amante da Palavra do Senhor, de
					tecnologia e esportes (sejam eles físicos ou eletrônicos). Espero que o meu conteúdo contenha alguma
					relevância para os senhores leitores, e seja edificante espiritualmente.</p>
				<p class="mb-5 text-sm/5.5">Bom proveito!</p>
			</div>
		</aside>
	</div>
</x-layout>
