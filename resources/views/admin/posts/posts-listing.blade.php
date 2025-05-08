<x-admin.layout>
	<x-site.page-heading>Postagens</x-site.page-heading>

	<section class="bg-white my-6 p-8">
		{{-- Topo da seção --}}
		<div class="pb-2">
			<a href="/sistema/posts/criar" class="text-white bg-brown-900 px-4 py-3 rounded">Criar postagem</a>
		</div>

		<div class="my-4">
			<div class="flex justify-between border-b mb-2 py-2">
				<div class="w-2/4 px-2 text-xs text-gray-500"><span>TITULO</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>CATEGORIA</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>AUTOR</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>AÇÕES</span></div>
			</div>

			@foreach ($posts as $post)
				<div class="border-b py-4 flex items-center">
					<div class="w-2/4 px-2">
						<p class="text-base">{{ $post->title }}</p>
						<span class="text-sm text-gray-600">ID: {{ $post->id }}</span>
					</div>

					<div class="flex-1 px-2">
						<p class="text-base">{{ $post->category->title }}</p>
					</div>

					<div class="flex-1 px-2">
						<p>{{ $post->user->name }}</p>
					</div>

					<div class="flex-1 px-2 space-x-4">
						<i class="text-[22px] ph-bold ph-note-pencil hover:text-brown-900 cursor-pointer transition-colors"></i>
						<i class="text-[22px] ph-bold ph-eye hover:text-brown-900 cursor-pointer transition-colors"></i>
						<i class="text-[22px] ph-bold ph-trash hover:text-red-800 cursor-pointer transition-colors"></i>
					</div>
				</div>
			@endforeach
		</div>
	</section>
</x-admin.layout>
