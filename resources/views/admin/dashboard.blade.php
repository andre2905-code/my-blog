<x-admin.layout>
	<h2>Visão geral</h2>

	<section class="bg-white my-6 p-8">
		<h3>Postagens mais visitadas</h3>

		{{-- //TODO: Filtrar posts por mais visitados --}}
		<div class="my-4">
			<div class="flex justify-between">
				<div class="flex-1 px-2"><span>TITULO</span></div>
				<div class="flex-1 px-2"><span>CATEGORIA</span></div>
				<div class="flex-1 px-2"><span>VISITAS</span></div>
			</div>

			<div class="border-y py-4 flex">
				<div class="flex-1 px-2">
					<p class="text-base">Maxime non deserunt reiciendis qui ut minus.</p>
					<span class="text-sm text-gray-600">ID: 2089</span>
				</div>

				<div class="flex-1 px-2">
					<p class="text-base">Categoria</p>
				</div>

				<div class="flex-1 px-2">
					<p class="text-base"><div class="bg-gray-200 w-fit p-1.5 rounded-lg">21957</div></p>
				</div>
			</div>
		</div>
	</section>
</x-admin.layout>
