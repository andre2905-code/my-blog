<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login | Painel administrativo</title>

	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="bg-brown-50 text-brown-900">
	<main class="min-h-screen flex items-center justify-center px-4">
		<form method="POST" action="{{ route('admin.login.store') }}"
			class="w-full max-w-md rounded-lg border border-brown-100 bg-white shadow-sm p-8 space-y-5">
			@csrf

			<h1 class="text-2xl font-semibold text-brown-800">Entrar no painel</h1>

			<div class="space-y-2">
				<label for="email" class="block text-sm font-medium text-brown-700">Email</label>
				<input
					id="email"
					type="email"
					name="email"
					value="{{ old('email') }}"
					required
					autofocus
					class="w-full h-11 rounded-md border border-brown-200 bg-white px-3 text-brown-900 placeholder:text-brown-400 focus:outline-none focus:ring-2 focus:ring-brown-300"
				>
				@error('email')
					<p class="text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<div class="space-y-2">
				<label for="password" class="block text-sm font-medium text-brown-700">Senha</label>
				<input
					id="password"
					type="password"
					name="password"
					required
					class="w-full h-11 rounded-md border border-brown-200 bg-white px-3 text-brown-900 placeholder:text-brown-400 focus:outline-none focus:ring-2 focus:ring-brown-300 focus:border-brown-300"
				>
				@error('password')
					<p class="text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<button
				type="submit"
				class="w-full h-11 rounded-md bg-brown-900 text-brown-50 font-medium transition-colors hover:bg-brown-800 focus:outline-none focus:ring-2 focus:ring-brown-300 focus:ring-offset-2">
				Entrar
			</button>
		</form>
	</main>
</body>
</html>
