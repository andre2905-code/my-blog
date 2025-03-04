<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>{{ $heading }}</title>
	<script src="https://cdn.tailwindcss.com"></script>

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
</head>

<body>
	<header>
		<div class="flex">
			<x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
			<x-nav-link href="/posts" :active="request()->is('/posts')">Posts</x-nav-link>
		</div>
	</header>
	<h1>{{ $heading }}</h1>
</body>

</html>
