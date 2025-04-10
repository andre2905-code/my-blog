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

	<title #heading>Blog do André</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body>

	{{-- Header --}}
	<header class="flex justify-between px-60 py-3 items-center">
		<div class="flex items-center justify-start min-w-40">
			LOGO
		</div>
		<nav class="flex">
			<x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
			<x-nav-link href="/posts" :active="request()->is('posts')">Posts</x-nav-link>
			<x-nav-link href="/tecnologia" :active="request()->is('Tecnologia')">Tecnologia</x-nav-link>
			<x-nav-link href="/lifestyle" :active="request()->is('lifestyle')">Lifestyle</x-nav-link>
			<x-nav-link href="/sobre" :active="request()->is('sobre')">Sobre</x-nav-link>
		</nav>
		<div class="flex min-w-40">
			<x-nav-link href="login" :active="request()->is('login')">Entrar</x-nav-link>
			<x-nav-link href="cadastro" :active="request()->is('cadastro')">Cadastrar</x-nav-link>
		</div>
	</header>

	<main>
		{{ $slot }}
	</main>

	<footer class="bg-[#573C27] text-white px-32 py-10">
		<div>
			<ul>
				<li>
					<x-nav-link  href="/posts">Posts</x-nav-link>
				</li>
				<li>
					<x-nav-link href="/tecnologia">Tecnologia</x-nav-link>
				</li>
				<li>
					<x-nav-link href="/lifestyle">Lifestyle</x-nav-link>
				</li>
				<li>
					<x-nav-link href="/sobre">Sobre</x-nav-link>
				</li>
			</ul>
		</div>
	</footer>
</body>

</html>
