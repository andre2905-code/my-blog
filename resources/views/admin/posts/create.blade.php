<x-admin.layout>
	<div class="flex flex-col gap-2">
		<x-admin.back-button href="/sistema/posts" />
		<x-admin.page-heading>Cadastro de postagem</x-admin.page-heading>
	</div>

	<x-admin.section>

		<x-admin.forms.form action="/sistema/posts/criar" method="POST" class="space-y-4">
			<div class="flex gap-4">
				<x-admin.forms.input name="post_title" label="Título" required />

				<div class="w-full flex flex-col gap-2">
					<x-admin.forms.label name="category" label="Categoria" />
					<select class="text-black text-sm px-2 rounded-sm h-9 border bg-inherit" type="category" name="category"
						id="category" required>
						<option value=""></option>
						<option value="Categoria 1">Categoria 1</option>
						<option value="Categoria 2">Categoria 2</option>
						<option value="Categoria 3">Categoria 3</option>
					</select>
				</div>
			</div>
			
			<div>
				<x-admin.forms.file-input name="image" label="Imagem da postagem"/>
			</div>

			<div class="space-y-2">
				<x-admin.forms.label name="content" label="Conteúdo do post" />
				<x-tinymce.tinymce-editor />
			</div>


			<div class="flex w-full pt-4">
				<x-admin.forms.button value="Cadastrar postagem" />
			</div>
		</x-admin.forms.form>

	</x-admin.section>

</x-admin.layout>
