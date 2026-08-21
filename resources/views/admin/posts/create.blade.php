<x-admin.layout>
	<div class="flex flex-col gap-2">
		<x-admin.back-button href="/sistema/posts" />
		<x-admin.page-heading>Cadastro de postagem</x-admin.page-heading>
	</div>

	<x-admin.section>

		@if($errors->any())
			<div class="bg-red-100 text-red-700 p-4 rounded">
				<ul class="list-disc list-inside">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif


		<x-admin.forms.form action="{{ route('admin.posts.store') }}" method="post" class="space-y-4" onsubmit="tinymce.triggerSave()">
			@csrf
			<div class="flex gap-4">
				<x-admin.forms.input name="title" label="Título" required />

				<div class="w-full flex flex-col gap-2">
					<x-admin.forms.label name="category" label="Categoria" />
					<select class="text-black text-sm px-2 rounded-sm h-9 border bg-inherit" type="category" name="category_id"
						id="category" required>
						<option value=""></option>
						@foreach ($categories as $category)
							<option value="{{ $category->id }}">{{ $category->title }}</option>
						@endforeach
					</select>
				</div>
			</div>

			<div>
				<x-admin.forms.file-input name="image" label="Imagem da postagem"/>
			</div>

			<div class="space-y-2">
				<x-admin.forms.label name="myeditorinstance" label="Conteúdo do post" />
				<x-tinymce.tinymce-editor />
			</div>


			<div class="flex w-full pt-4">
				<x-admin.forms.button value="Cadastrar postagem" />
			</div>
		</x-admin.forms.form>

	</x-admin.section>

</x-admin.layout>
