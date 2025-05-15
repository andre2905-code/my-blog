<x-admin.layout>
	<x-admin.page-heading>Comentários</x-admin.page-heading>

	<section class="bg-white my-6 p-8 rounded-sm">
		<x-admin.button-create>Criar comentário</x-admin.button-create>
		{{-- <div class="pb-2">
			<a href="/sistema/posts/categorias/criar" class="text-white bg-brown-900 px-4 py-3 rounded">Criar comentário</a>
		</div> --}}

		<div class="my-4">
			<div class="flex justify-between border-b mb-2 py-2 sticky top-0 bg-white">
				<div class="w-1/3 px-2 text-xs text-gray-500"><span>TITULO</span></div>
				<div class="w-1/3 flex-shrink-0 px-2 text-xs text-gray-500"><span>USUÁRIO</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>ATIVO</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>AÇÕES</span></div>
			</div>

			@foreach ($comments as $comment)
				<div class="border-b py-4 flex items-center">
					<div class="w-1/3 pl-2 pr-8">
						<p class="text-base">{{ $comment->title }}</p>
						<span class="text-sm text-gray-600">ID: {{ $comment->id }}</span>
					</div>

					<div class="w-1/3 pl-2 pr-8">
						<p class="text-base">{{ $comment->user->name }}</p>
						<p class="text-sm text-gray-600">ID: {{ $comment->user_id }}</p>
					</div>

					<div class="flex-1 pl-2 pr-8">
						<label class="switch">
							<div class="switch-wrapper">
								<input type="checkbox" />
								<span class="switch-button"></span>
							</div>
						</label>
					</div>

					<div class="flex-1 pl-2 pr-8 space-x-4">
						<i class="text-[22px] ph-bold ph-note-pencil hover:text-brown-900 cursor-pointer transition-colors"></i>
						<i class="text-[22px] ph-bold ph-trash hover:text-red-800 cursor-pointer transition-colors"></i>
					</div>
				</div>

			@endforeach
			{{-- <div>{{ $comments->links() }}</div> --}}
		</div>
	</section>
</x-admin.layout>
