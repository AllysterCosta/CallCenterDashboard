<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <!-- <link rel="stylesheet" href="/css/style.css"> -->
    <title>Dashboard</title>
</head>

<body class="bg-gray-100 text-gray-900">
    <!-- CONTAINER GRID -->
    <div class="grid grid-cols-5 grid-rows-8 gap-2 p-4">

        <!-- div1 -->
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
                    <span id="userName">Allyster</span>
                    <i data-feather="user" class="text-gray-700"></i>
                </div>

                <button class="text-gray-600 hover:text-red-500">
                    <i data-feather="log-out"></i>
                </button>
            </div>
        </div>

        <!-- div2 Campos de escolha-->
        <div class="col-span-5 bg-white rounded-lg p-4 shadow row-start-2">
            <div class="flex gap-6 flex-wrap items-center justify-between">

                <!-- Operação -->
                <div class="flex items-center gap-2 flex-1">
                    <label for="operation" class="text-gray-700 font-semibold whitespace-nowrap">Operação:</label>
                    <select id="operation"
                        class="min-w-[180px] border border-gray-300 bg-white rounded-lg px-3 py-2 text-sm text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option>Central SAC</option>
                    </select>
                </div>

                <!-- Gestor -->
                <div class="flex items-center gap-2 flex-1">
                    <label for="manager" class="text-gray-700 font-semibold whitespace-nowrap">Gestor:</label>
                    <!-- Supervisor -->
                    <select id="managerName" class="border rounded px-3 py-1 text-sm w-48">
                        <!-- options serão carregadas via JS -->
                    </select>
                </div>

                <!-- Operador -->
                <div class="flex items-center gap-2 flex-1">
                    <label for="operator" class="text-gray-700 font-semibold whitespace-nowrap">Operador:</label>
                    <select id="operatorName" class="border rounded px-3 py-1 text-sm w-48">
                        <!-- options serão carregadas via JS -->
                    </select>
                </div>
            </div>
        </div>


        <!-- div3 Campos de visualização dos resultados-->
        <div id="indicadoresCards" class="col-span-2 row-span-3 row-start-3 bg-white rounded-lg p-4 shadow">
            <!-- Resultados -->
            <div id="indicadoresCardsGrid" class="grid grid-cols-2 gap-2">
                <!-- TMA -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">TMA:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span id="tma"
                            class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
                <!-- TMIA -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">TMIA:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span id="tmia"
                            class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
                <!-- Qualidade -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">Qualidade:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span id="quality"
                            class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
                <!-- Retenção -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">Retenção:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span
                            id="retention" class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
                <!-- NPS -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">NPS:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span id="nps"
                            class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
                <!-- UPGRADE -->
                <div class="rounded-xl overflow-hidden shadow-sm flex flex-col w-full h-full">
                    <div class="bg-blue-400 text-white text-center py-2 text-sm w-full"><span
                            class="text-sm font-medium text-white font-semibold">Upgrade:</span>
                    </div>
                    <div class="bg-blue-100 text-blue-800 text-center py-4 text-xl font-bold w-full"><span id="Upgrade"
                            class="text-xl font-bold text-gray-800 mt-1">--</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- div4 -->
        <div class="col-span-2 row-span-2 row-start-6 bg-white rounded-lg p-4 shadow">
            <h3 class="text-lg font-bold mb-2">Gráficos de Comparação</h3>
            <canvas id="monthlyComparisonChart" class="w-full h-[200px]" width="400" height="200"
                style="background:#eee"></canvas>
        </div>

        <!-- div5 -->
        <div class="col-span-2 row-span-5 col-start-3 row-start-3 bg-white rounded-lg p-4 shadow">
            <div class="flex justify-between gap-4">
                <!-- Coluna Operador -->
                <div class="flex flex-col justify-start">
                    <h4 class="text-lg font-semibold text-gray-700 mb-4">Operador</h4>
                    <div id="operatorResults" class="space-y-2 text-sm text-gray-800">
                        <!-- Conteúdo dinâmico via JS -->
                    </div>
                </div>
                <!-- Coluna equipe -->
                <div class="flex flex-col justify-start">
                    <h4 class="text-lg font-semibold text-gray-700 mb-4">Equipe</h4>
                    <div id="teamResults" class="space-y-2 text-sm text-gray-800">
                        <!-- Conteúdo dinâmico via JS -->
                    </div>
                </div>
            </div>
        </div>

        <!-- div6 -->
        <div class="row-span-5 col-start-5 row-start-3 bg-white rounded-xl p-4 shadow">
            <h4 class="text-lg font-semibold text-gray-700 mb-4">Metas da Operação</h4>

            <div id="goalsList" class="grid grid-cols-1 gap-4">
                <!-- Conteúdo dinâmico aqui -->
            </div>
        </div>

        <!-- div7 -->
        <div class="col-span-5 row-start-8 bg-white rounded-lg p-4 shadow text-center text-sm text-gray-600">
            Desenvolvido por Allyster Marques - 2025
        </div>
    </div>


    <!-- Feather icons render -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script>feather.replace()</script>
    <!-- Importação dos scripts de graficos -->
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('scripts/dashboard.js') }}"></script>
    <script src="{{ asset('scripts/dadosOperador.js') }}"></script>
    <script src="{{ asset('scripts/metas.js') }}"></script>
</body>


<!-- Ativar os ícones do Feather -->
<script>
    feather.replace()
</script>

</html>