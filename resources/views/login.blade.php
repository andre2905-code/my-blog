<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Login - [Blog do andre]</title>
	@vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body>

	<main id="login-page-main" class="h-screen w-screen flex justify-center items-center text-white">

		<div class="flex justify-between w-[60%] gap-20">

			<div class="w-1/2 flex flex-col gap-8 justify-center">
				<span class="text-6xl font-bold">Seja bem vindo de volta</span>
				<p class="text-2xl">É um prazer te receber de volta</p>
			</div>

			<form action="" class="w-[40%] flex flex-col gap-7">

				<h1 class="text-4xl font-bold text-center text-white">Entrar</h1>

				<div class="w-full flex flex-col gap-2">
					<label for="email">Email</label>
					<input class="text-black border-b border-black p-1 rounded-sm" type="email" name="email" id="email">
				</div>

				<div class="w-full flex flex-col gap-2">
					<label for="password">Senha</label>
					<input class="text-black border-b border-black p-1 rounded-sm" type="password" name="password" id="password">
				</div>

				<button class="bg-orange-900 text-white w-fit py-1 px-6 font-bold rounded-sm">Entrar</button>

				<a href="" class="underline text-sm hover:text-blue-300">Esqueceu sua senha?</a>
				
			</form>

		</div>

	</main>

</body>

</html>
