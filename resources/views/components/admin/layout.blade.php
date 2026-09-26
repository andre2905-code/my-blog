<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
		integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
		crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	{{-- Phosphor icons --}}
	<link rel="stylesheet" type="text/css"
		href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/bold/style.css" />
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

	<x-tinymce.tinymce-config />

	<title>Sistema - Meu Blog</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])

</head>

<body class="text-sm">
	<div class="flex">
		<header class="w-64 fixed h-screen p-5 bg-brown-900 text-white">
			<div class="mb-5">Logo</div>

			{{-- Menu de navegação --}}
			<nav>
				<ul class="space-y-2">

					{{-- Dashboard --}}
					<li class="list-none">
						<x-admin.nav-link href="/sistema" :active="request()->is('sistema')">
							<i class="ph-bold ph-stack text-lg w-5 mr-3"></i>
							<span>Dashboard</span>
						</x-admin.nav-link>
					</li>

					{{-- Postagens --}}
					<li class="list-none">
						<x-admin.nav-link href="/sistema/posts" :active="request()->is('sistema/posts')">
							<i class="ph-bold ph-pencil-simple-line text-lg w-5 mr-3"></i>
							<span>Postagens</span>
						</x-admin.nav-link>
					</li>

					<li class="list-none">
						<x-admin.nav-link href="{{ route('admin.categories.list') }}" :active="request()->is('sistema/posts/categorias')">
							<i class="ph-bold ph-list text-lg w-5 mr-3"></i>
							<span>Categorias</span>
						</x-admin.nav-link>
					</li>

					<li class="list-none">
						<x-admin.nav-link href="{{ route('admin.comments.list') }}" :active="request()->is('sistema/posts/comentarios')">
							<i class="ph-bold ph-chat text-lg w-5 mr-3"></i>
							<span>Comentários</span>
						</x-admin.nav-link>
					</li>


					{{-- Usuários --}}
					<li class="list-none">
						<x-admin.nav-link href="/sistema/usuarios" :active="request()->is('sistema/usuarios')">
							<i class="ph-bold ph-users text-lg w-5 mr-3"></i>
							<span>Usuários</span>
						</x-admin.nav-link>
					</li>

					{{-- Administradores --}}
					<li class="list-none">
						<x-admin.nav-link href="/sistema/administradores" :active="request()->is('sistema/administradores')">
							<i class="ph-bold ph-user text-lg w-5 mr-3"></i>
							<span>Administradores</span>
						</x-admin.nav-link>
					</li>
				</ul>
			</nav>
		</header>

		<div class="bg-gray-100 w-full h-full min-h-screen">
			<main class="p-8 mx-auto relative left-[128px]" style="width: calc(100% - 256px); max-width: 1300px;">
				{{ $slot }}
			</main>
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			@if (session('success'))
				window.Toast.fire({
					icon: 'success',
					title: @json(session('success')),
				});
			@endif

			@if (session('error'))
				window.Toast.fire({
					icon: 'error',
					title: @json(session('error')),
				});
			@endif
		});
	</script>
</body>

</html>
