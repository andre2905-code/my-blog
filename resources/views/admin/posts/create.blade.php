<x-admin.layout>
	<x-admin.page-heading>Hello create post page</x-admin.page-heading>

	<x-admin.section>

		<x-admin.forms.form action="" method="POST">
			<div class="flex gap-4">
				<x-admin.forms.input name="post_title" label="Título" />

				<div class="w-full flex flex-col gap-2">
					<x-admin.forms.label name="category" label="Categoria" />
					<select class="text-black text-sm px-2 rounded-sm h-9 border bg-inherit" type="category" name="category"
						id="category">
						<option value="Categoria 1">Categoria 1</option>
						<option value="Categoria 2">Categoria 2</option>
						<option value="Categoria 3">Categoria 3</option>
					</select>
				</div>
			</div>
			<textarea name="blog_content" id="blog_content" cols="30" rows="10" class="border mt-6"></textarea>
		</x-admin.forms.form>

	</x-admin.section>

</x-admin.layout>
