<x-site.layout>
    <div class="mx-auto w-full max-w-[1400px] px-4 py-12">
        <div class="mb-16 text-brown-700">
            <h1 class="text-4xl mb-4 font-medium">Perfil do Usuário</h1>
            <p class="max-w-2xl text-lg text-brown-600">Informações do usuário autenticado.</p>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Informações do Usuário</h2>
            <p><strong>Nome:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            {{-- Adicione mais informações do usuário conforme necessário --}}
        </div>
    </div>
</x-site.layout>