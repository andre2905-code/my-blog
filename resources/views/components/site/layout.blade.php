<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" type="text/css"
		href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/bold/style.css" />

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
		rel="stylesheet">

	<title #heading>Diário d'um peregrino</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="font-display">

	{{-- Header --}}
	<header class="relative border-b shadow-sm">
		<div class="container p-4 mx-auto w-full max-w-[1400px]">
			<div class="flex justify-between items-center">
				<a href="/" class="logo text-2xl md:text-5xl font-medium text-brown-700">
					<span class="font-medium">Diário d'um Peregrino</span>
				</a>

				<nav class="flex items-center space-x-8">
					@foreach ($categories as $category)
						<x-site.nav-link href="/categories/{{ $category->slug }}" :active="request()->is('{{ $category->slug }}')">
							{{ $category->title }}
						</x-site.nav-link>
					@endforeach

					@guest
						<div class="flex ml-4">
							<a href="{{ route('blog.login') }}" class="border border-gray-100 px-3 h-9 flex items-center justify-center gap-1 text-gray-700 rounded-md text-2sm font-medium">
								<span>Entrar</span>
							</a>
							<a href="{{ route('blog.register') }}"
								class="border border-gray-100 px-3 h-9 flex items-center justify-center gap-1 text-white rounded-md text-2sm font-medium bg-brown-900 ml-2">
								<span>Cadastrar</span>
							</a>
						</div>
					@endguest

					@auth
						<div class="flex ml-4">
							<a href="/perfil" class="border border-gray-100 px-3 h-9 flex items-center justify-center gap-1 text-gray-700 rounded-md text-2sm font-medium">
								<i class="ph-bold ph-user"></i>
								{{-- <span>{{ auth()->user()->name }}</span> --}}
							</a>
						</div>
					@endauth
				</nav>
			</div>


			{{-- <a href="/" class="flex items-center justify-start">
				LOGO
			</a>
			<nav class="flex gap-6">
				@foreach ($categories as $category)
				<x-site.nav-link href="/categories/{{ $category->slug }}" :active="request()->is('{{ $category->slug }}')">{{
					$category->title }}</x-site.nav-link>
				@endforeach
				<x-site.nav-link href="/sobre" :active="request()->is('sobre')">Sobre</x-site.nav-link>
			</nav>
			<div class="flex justify-end gap-6">
				@auth
				<form action="/logout" method="POST">
					@csrf
					@method("DELETE")
					<button class="cursor-pointer">Sair</button>
				</form>
				@endauth
				@guest
				<x-site.nav-link href="/login" :active="request()->is('login')">Entrar</x-site.nav-link>
				<x-site.nav-link href="/cadastro" :active="request()->is('cadastro')">Cadastrar</x-site.nav-link>
				@endgues
			</div> --}}
		</div>
	</header>

	<main>
		{{ $slot }}
	</main>

	<footer class="bg-brown-700 text-brown-100">
		<div class="container mx-auto px-4 py-12">
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
				<div>
					<h3 class="text-xl font-bold mb-4 text-brown-100">
						Diário d'um Peregrino
					</h3>
					<p class="mb-4 text-brown-200">Um espaço para compartilhar experiências pessoais, reflexões sobre a Palavra de Deus e descobertas no mundo da tecnologia.</p>
				</div>

				<div>
					<h3 class="text-xl font-bold mb-4 text-brown-100">Links rápidos</h3>
					<ul class="space-y-2">
						@foreach($categories as $category)
							<li>
								<a href="/categories/{{ $category->slug }}" class="hover:text-white transition duration-200">{{ $category->title }}</a>
							</li>
						@endforeach
					</ul>
				</div>
			</div>

			<div class="border-t border-brown-600 mt-8 pt-8 text-center text-brown-300">
				<p>2025 [Nome do blog]. Todos os direitos reservados</p>
			</div>
		</div>
	</footer>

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
