<x-layout>


	{{-- Presentation section --}}
	<div class="flex flex-col justify-center gap-5 items-center h-60"
		style="background: linear-gradient(267deg, #204F95 -11.21%, #0A192F 56.45%, #204F95 115.08%);">
		<h1 class="text-4xl font-bold text-white">Bem vindo, visitante</h1>
		<p class="text-white">O que acha de conferir as minhas postagens mais recentes abaixo?</p>
	</div>

	{{-- Main section of the home page --}}


	{{-- Recent posts section --}}
	<div class="mx-96 my-8 flex gap-16">
		<section class="w-[70%]">
			<div class="mb-8">
				<h2 class="text-3xl font-bold">Posts mais recentes</h2>
			</div>

			<article class="flex flex-col gap-2">
				<div>
					<img src="https://placehold.co/500x280" alt="Imagem do post" class="w-full">
				</div>

				<div class="">
					<h3 class="text-2xl my-4 font-medium">Exemplo de título do post</h3>
					<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus sunt suscipit porro illo vero corporis delectus tempore repudiandae dolores hic itaque magnam quis, ut autem odio quas nobis impedit saepe?...</p>
					<div>
						<div>
							<i class="fa fa-heart"></i>
						</div>
					</div>
				</div>
			</article>

		</section>
		<aside class="bg-gray-100 w-[30%]">
			aside
		</aside>
	</div>
</x-layout>
