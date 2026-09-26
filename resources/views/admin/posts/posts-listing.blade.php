<x-admin.layout>

	<x-admin.toast class="bg-green-100 text-green-700 p-4 rounded" />
	<x-admin.page-heading>Postagens</x-admin.page-heading>

	<section class="bg-white my-6 p-8">
		{{-- Topo da seção --}}
		<x-admin.button-create href="/sistema/posts/criar">Criar postagem</x-admin.button-create>

		<div class="my-4">
			<div class="flex justify-between border-b mb-2 py-2 sticky top-0 bg-white">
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
						<p>{{ $post->admin->name }}</p>
					</div>

					<div class="flex-1 px-2 space-x-4">

						<a href="{{ route("admin.posts.edit", ['post' => $post]) }}">
							<i class="text-[22px] ph-bold ph-note-pencil hover:text-brown-900 cursor-pointer transition-colors"></i>
						</a>

						<i class="text-[22px] ph-bold ph-eye hover:text-brown-900 cursor-pointer transition-colors"></i>

						<form action="{{ route("admin.posts.destroy", ['id' => $post->id]) }}" method="POST" class="form-delete inline">
							@csrf
							@method('DELETE')
							<button type="submit">
								<i class="text-[22px] ph-bold ph-trash hover:text-brown-900 cursor-pointer transition-colors"></i>
							</button>

						</form>
					</div>
				</div>

			@endforeach

		</div>
	</section>
</x-admin.layout>
