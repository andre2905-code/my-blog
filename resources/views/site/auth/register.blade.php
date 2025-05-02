<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<title>Login - [Blog do andre]</title>
	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body>

	<main id="login-page-main" class="h-screen w-screen flex justify-center items-center text-white">

		<div class="flex justify-between w-[60%] gap-20">

			<div class="w-1/2 flex flex-col gap-8">
				<h1 class="text-6xl font-bold">Seja bem vindo! Junte-se a nós.</h1>
				<p class="text-2xl text-ora">“There is no greater agony than bearing an untold story inside you.”</p>
				<p>~ Maya Angelou</p>
			</div>

			<form method="POST" action="/cadastro" enctype="multipart/form-data" class="w-[40%] flex flex-col gap-7">
				@csrf
				@method("POST")

				<h2 class="text-4xl font-bold text-center text-white">Cadastrar</h2>

				<div class="w-full flex flex-col gap-2">
					<label for="name">Nome</label>
					<input class="text-black border-black p-2 h-8 rounded-sm" type="text" name="name" id="name">
				</div>

				<div class="w-full flex flex-col gap-2">
					<label for="email">Email</label>
					<input class="text-black border-black p-2 h-8 rounded-sm" type="email" name="email" id="email">
				</div>

				<div class="w-full flex flex-col gap-2">
					<label for="password">Senha</label>
					<input class="text-black border-black p-2 h-8 rounded-sm " type="password" name="password" id="password">
				</div>

				<div class="w-full flex flex-col gap-2">
					<label for="image">Foto de perfil</label>
					<input class="text-black border-black p-2 rounded-sm bg-white" type="file" name="image" id="image">
				</div>

				<button class="bg-brown-900 text-white w-fit py-[6px] px-6 font-medium rounded-sm">Cadastrar</button>

				<a href="/login" class="underline text-sm hover:text-orange-200">Já possui uma conta?</a>

			</form>

		</div>

	</main>

</body>

</html>
