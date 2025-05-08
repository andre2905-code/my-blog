<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
		integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
		crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<title>Sistema - Meu Blog</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])

</head>

<body class="text-sm">
	<div class="flex">
		<header class="w-64 fixed h-screen p-5 bg-white">
			<div class="mb-5">Logo</div>

			{{-- Menu de navegação --}}
			<nav>
				<ul class="space-y-2">

					{{-- Dashboard --}}
					<li class="list-none">
						<span>
							<x-admin.nav-link href="/sistema" :active="request()->is('/sistema')">
								<i class="fa fa-layer-group text-sm w-5 mr-3"></i>
								<span>Dashboard</span>
							</x-admin.nav-link>
						</span>
					</li>

					{{-- Postagens --}}
					<li class="list-none">
						<span class="hover:text-brown-900 cursor-pointer transition-colors flex items-center py-2" id="nav-item">
							<i class="fa fa-feather text-sm w-5 mr-3"></i>
							<span>Postagens</span>
							<i class="fa fa-chevron-right text-[10px] ml-auto transition-all"></i>
						</span>

						<ul class="ml-5 pl-5 relative h-0 transition-all border-l border-gray-200" id="drop-down">
							<li class="list-none py-2">
								<span>
									<x-admin.nav-link href="/sistema/posts"
										:active="request()->is('/sistema/posts')">Listagem</x-admin.nav-link>
								</span>
							</li>

							<li class="list-none py-2">
								<span>
									<x-admin.nav-link href="/sistema/posts/categorias"
										:active="request()->is('/posts/categorias')">Categorias</x-admin.nav-link>
								</span>
							</li>

							<li class="list-none py-2">
								<span>
									<x-admin.nav-link href="/sistema/posts/comentarios"
										:active="request()->is('/posts/comentarios')">Comentários</x-admin.nav-link>
								</span>
							</li>
						</ul>
					</li>

					{{-- Administradores --}}
					<li class="list-none">
						<span>
							<x-admin.nav-link href="/sistema/administradores">
								<i class="fa fa-user-lock w-5 mr-3"></i>
								<span>Administradores</span>
							</x-admin.nav-link>
						</span>
					</li>
				</ul>
			</nav>
		</header>

		<div class="bg-gray-100 w-full h-screen">
			<main class="p-8  mx-auto relative left-[128px]" style="width: calc(100% - 256px); max-width: 1300px;">{{ $slot }}</main>
		</div>
	</div>
</body>

</html>
