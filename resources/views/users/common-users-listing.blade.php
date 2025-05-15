<x-admin.layout>
	<x-admin.page-heading>Usuários</x-admin.page-heading>

	<section class="bg-white my-6 p-8 rounded-sm">
		<x-admin.button-create>Criar usuário</x-admin.button-create>

		<div class="my-4">
			<div class="flex justify-between border-b mb-2 py-2 sticky top-0 bg-white">
				<div class="w-2/5 px-2 text-xs text-gray-500"><span>TITULO</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>EMAIL</span></div>
				<div class="flex-1 flex-shrink-0 px-2 text-xs text-gray-500"><span>AÇÕES</span></div>
			</div>

			@foreach ($users as $user)
				<div class="border-b py-4 flex items-center">
					<div class="w-2/5 px-2">
						<p class="text-base">{{ $user->name }}</p>
						<span>ID: {{ $user->id }}</span>
					</div>

					<div class="flex-1 px-2">
						<p class="text-base">{{ $user->email }}</p>
					</div>

					<div class="flex-1 px-2 space-x-4">
						<i class="text-[22px] ph-bold ph-note-pencil hover:text-brown-900 cursor-pointer transition-colors"></i>
						<i class="text-[22px] ph-bold ph-trash hover:text-red-800 cursor-pointer transition-colors"></i>
						Lorem ipsum, dolor sit amet consectetur adipisicing elit. Saepe tempora unde quidem. Labore magnam architecto, soluta molestias est, itaque doloribus laborum animi reprehenderit dignissimos libero dolor explicabo rerum. Debitis, reiciendis.
					</div>
				</div>

			@endforeach
			{{-- <div>{{ $users->links() }}</div> --}}
		</div>
	</section>
</x-admin.layout>
