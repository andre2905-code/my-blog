<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
		integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
		crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<title #heading>Blog do André</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body>

	{{-- Header --}}
	<header class="flex justify-between px-60 py-6 items-center">
		<a href="/" class="flex items-center justify-start">
			LOGO
		</a>
		<nav class="flex gap-6">
			<x-site.nav-link href="/posts" :active="request()->is('posts')">Posts</x-site.nav-link>

			@foreach ($categories as $category)
				<x-site.nav-link href="/categories/{{ $category->slug }}" :active="request()->is('{{ $category->slug }}')">{{ $category->title }}</x-site.nav-link>
			@endforeach

			{{--<x-site.nav-link href="/posts/tecnologia" :active="request()->is('posts/tecnologia')">Tecnologia</x-site.nav-link>
			<x-site.nav-link href="/lifestyle" :active="request()->is('posts/lifestyle')">Lifestyle</x-site.nav-link> --}}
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
		</div>
	</header>

	<main>
		{{ $slot }}
	</main>

	<footer class="bg-[#573C27] text-white px-32 py-10">
		<div>
			<ul>
				<li>
					<x-site.nav-link  href="/posts">Posts</x-site.nav-link>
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
