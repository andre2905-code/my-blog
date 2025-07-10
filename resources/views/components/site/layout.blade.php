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

	<title #heading>Blog do Dézin</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="font-display">

	{{-- Header --}}
	<header class="relative border-b shadow-sm">
		<div class="container p-4 mx-auto w-full max-w-[1400px]">
			<div class="flex justify-between items-center">
				<a href="/" class="text-2xl md:text-3xl font-medium text-brown-700">
					<span>Caminho da Sabedoria</span>
				</a>

				<nav class="flex items-center space-x-8">
					@foreach ($categories as $category)
						<x-site.nav-link href="/categories/{{ $category->slug }}" :active="request()->is('{{ $category->slug }}')">
							{{ $category->title }}
						</x-site.nav-link>
					@endforeach

					<div class="flex ml-4">
						<a href="/login" class="border border-gray-100 px-3 h-9 flex items-center justify-center gap-1 text-gray-700 rounded-md text-2sm font-medium">
							<i class="ph-bold ph-sign-in"></i>
							<span>Entrar</span>
						</a>
						<a href="/login"
							class="border border-gray-100 px-3 h-9 flex items-center justify-center gap-1 text-white rounded-md text-2sm font-medium bg-brown-900 ml-2">
							<i class="ph-bold ph-user-plus"></i>
							<span>Cadastrar</span>
						</a>
					</div>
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
				@endguest
			</div> --}}
		</div>
	</header>

	<main>
		{{ $slot }}
	</main>

	<footer class="bg-[#573C27] text-white px-32 py-10">
		<div>
			<ul>
				<li>
					<x-site.nav-link href="/posts">Posts</x-site.nav-link>
				</li>
				<li>
					<x-site.nav-link href="/tecnologia">Tecnologia</x-site.nav-link>
				</li>
				<li>
					<x-site.nav-link href="/lifestyle">Lifestyle</x-site.nav-link>
				</li>
				<li>
					<x-site.nav-link href="/sobre">Sobre</x-site.nav-link>
				</li>
			</ul>
		</div>
	</footer>
</body>

</html>
