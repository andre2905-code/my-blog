<x-layout>
	<x-slot:heading>
		Página de posts
	</x-slot:heading>

	<section class="mx-60 my-16">
		<h1 class="text-3xl font-bold text-brown-900 my-7">Posts</h1>

		<div class="grid grid-cols-3 gap-20">
			@for ($i = 0; $i < 12; $i++)
				<article class="flex flex-col gap-2">
						<div>
							<img src="https://picsum.photos/seed/{{ rand(0, 10000) }}/500/220" alt="Imagem do post" class="w-full">
						</div>
						<div class="">
							<a href="post/{{ $i }}" class="hover:text-brown-700">
								<h3 class="text-2xl my-4 font-medium">Exemplo de título do post</h3>
								<p class="h-24 overflow-hidden text-ellipsis mb-2">
									Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus sunt suscipit porro illo vero corporis
									delectus tempore repudiandae dolores hic itaque magnam quis, ut autem odio quas nobis impedit saepe? Lorem
									ipsum dolor sit amet consectetur adipisicing elit. Natus sunt suscipit porro illo vero corporis delectus
									tempore
									repudiandae dolores hic itaque magnam quis, ut autem odio quas nobis impedit saepe? Lorem ipsum dolor sit
									amet consectetur adipisicing elit. Natus sunt suscipit porro illo vero corporis delectus tempore
									repudiandae dolores hic itaque magnam quis, ut autem odio quas nobis impedit saepe?Lorem ipsum dolor sit
									amet consectetur adipisicing elit. Natus sunt suscipit porro illo vero corporis delectus tempore
									repudiandae dolores hic itaque magnam quis, ut autem odio quas nobis impedit saepe?
								</p>
							</a>
							<hr />
							<div class="flex justify-between mt-2.5">
								<div class="flex ">
									<div>
										<p class="font-medium">Nome do autor</p>
										<small>01/01/2021</small>
									</div>
								</div>
								<div class="flex justify-end gap-6">
									<div class="flex items-start gap-1">
										<small>100 Visualizações</small>
									</div>
									<div class="flex items-start gap-1">
										<small>100 Comentários</small>
									</div>
								</div>
							</div>
						</div>
				</article>
			@endfor
		</div>

	</section>
</x-layout>
