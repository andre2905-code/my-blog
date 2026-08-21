<x-admin.layout>
	<div class="flex flex-col gap-2">
		<x-admin.back-button href="{{ route('admin.posts.list') }}" />
		<x-admin.page-heading>Editar {{ $post->title }}</x-admin.page-heading>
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


		<x-admin.forms.form action="{{ route('admin.posts.update', ['id' => $post->id]) }}" method="post" class="space-y-4" onsubmit="tinymce.triggerSave()">
			@csrf
			<div class="flex gap-4">
				<x-admin.forms.input name="title" label="Título" value="{{ old('title', $post->title) }}" required />

				<div class="w-full flex flex-col gap-2">
					<x-admin.forms.label name="category" label="Categoria" />
					<select class="text-black text-sm px-2 rounded-sm h-9 border bg-inherit" type="category" name="category_id"
						id="category" required>
						<option value=""></option>
						@foreach ($categories as $category)
							<option
								value="{{ $category->id }}"
								@selected(old('category_id', $post->category_id == $category->id))
							>
								{{ $category->title }}
							</option>
						@endforeach
					</select>
				</div>
			</div>

			<div>
				<x-admin.forms.file-input name="image" label="Imagem da postagem"/>
			</div>

			<div class="space-y-2">
				<x-admin.forms.label name="myeditorinstance" label="Conteúdo do post" />
				<x-tinymce.tinymce-editor :content="$post->content" />
			</div>


			<div class="flex w-full pt-4">
				<x-admin.forms.button value="Editar postagem" />
			</div>
		</x-admin.forms.form>

	</x-admin.section>

</x-admin.layout>
