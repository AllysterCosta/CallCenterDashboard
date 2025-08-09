<div class="col-span-5 bg-white rounded-lg p-4 shadow flex justify-between items-center">
    <!-- Esquerda: Título e botões -->
    <div class="flex items-center gap-6">
        <h1 class="text-2xl font-bold text-gray-800">Acompanhamento</h1>
        <button class="flex items-center gap-1 text-gray-600 hover:text-blue-600">
            <i data-feather="monitor"></i>
            <span>Painel</span>
        </button>
        <button class="flex items-center gap-1 text-gray-600 hover:text-blue-600">
            <i data-feather="bar-chart-2"></i>
            <span>Gráficos</span>
        </button>
    </div>

    <!-- Direita: ícone de usuário e logout -->
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span id="userName">{{ auth()->user()->name ?? 'Usuário' }}</span>
            <i data-feather="user" class="text-gray-700"></i>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-gray-600 hover:text-red-500" title="Sair">
                <i data-feather="log-out"></i>
            </button>
        </form>
    </div>
</div>