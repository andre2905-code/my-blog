<x-admin.layout>
	<x-admin.page-heading>Categorias</x-admin.page-heading>

	<section class="bg-white my-6 p-8 rounded-sm">
		<button class="text-white bg-brown-900 px-4 py-3 rounded" id="create_category">Criar categoria</button>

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

		<div class="fixed top-0 left-0 bg-[#00000050] h-screen w-screen z-0 hidden" id="modal-wrapper">
			<div class="w-fit mx-auto my-7 h-full max-h-[90%] flex items-center">

				{{-- Modal --}}
				<div class="bg-white p-4 rounded space-y-3">
					<div class="flex justify-between items-center">
						<h3 class="text-xl w-96">Criar categoria</h3>
						<div class="text-base text-brown-900 cursor-pointer p-2 border-2 border-brown-200 flex justify-center items-center rounded" id="close_popup_button">
							<i class="ph-bold ph-x"></i>
						</div>
					</div>

					<hr>

					<x-admin.forms.form action="/sistema/posts/categorias/criar">
							<x-admin.forms.input name="title" label="Título da categoria"/>

							<x-admin.forms.input name="slug" label="Caminho final da URL" />

							<hr>

							<div class="mt-4 flex justify-center">
								<x-admin.forms.button value="Cadastrar" />
							</div>
					</x-admin.forms.form>
				</div>
			</div>
		</div>

	</section>
</x-admin.layout>
