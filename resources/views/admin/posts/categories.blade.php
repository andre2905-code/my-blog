<x-admin.layout>
	<x-site.page-heading>Hello from categories page</x-site.page-heading>

	<section class="bg-white my-6 p-8 rounded-sm">
		<div class="pb-2">
			<a href="/sistema/posts/categorias/criar" class="text-white bg-brown-900 px-4 py-3 rounded">Criar postagem</a>
		</div>

		<div class="my-4">
			<div class="flex justify-between border-b mb-2 py-2">
				<div class="w-2/4 px-2 text-xs text-gray-500"><span>TITULO</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>POSTAGENS</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>AÇÕES</span></div>
			</div>

			@foreach ($categories as $category)
				<div class="border-b py-4 flex items-center">
					<div class="w-2/4 px-2">
						<p class="text-base">{{ $category->title }}</p>
					</div>

					<div class="flex-1 px-2">
						<p>
						<div class="bg-gray-200 w-fit min-w-8 p-1.5 rounded-lg text-center">
							{{ count($category->posts) }}
						</div>
						</p>
					</div>

					<div class="flex-1 px-2 space-x-4">
						<i class="text-[22px] ph-bold ph-note-pencil hover:text-brown-900 cursor-pointer transition-colors"></i>
						<i class="text-[22px] ph-bold ph-trash hover:text-red-800 cursor-pointer transition-colors"></i>
					</div>
				</div>

			@endforeach
		</div>

	</section>
</x-admin.layout>
