<div class="col-span-5 bg-white rounded-lg p-4 shadow row-start-2">
    <div class="flex gap-6 flex-wrap items-center justify-between">

        <!-- Operação -->
        <div class="flex items-center gap-2 flex-1">
            <label for="operation" class="text-gray-700 font-semibold whitespace-nowrap">Operação:</label>
            <select id="operation"
                class="min-w-[180px] border border-gray-300 bg-white rounded-lg px-3 py-2 text-sm text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option value="">Selecione operação</option>
                @foreach ($operacoes as $operacao)
                    <option value="{{ $operacao->id }}">{{ $operacao->nome }}</option>
                @endforeach
            </select>
        </div>

        <!-- Gestor -->
        <div class="flex items-center gap-2 flex-1">
            <label for="manager" class="text-gray-700 font-semibold whitespace-nowrap">Gestor:</label>
            <!-- Supervisor -->
            <select id="managerName"
                class="min-w-[180px] border border-gray-300 bg-white rounded-lg px-3 py-2 text-sm text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option value="">Selecione um gestor</option>
                @foreach($operacoes as $operacao)
                <optgroup label="{{ $operacao->nome }}">
                    @foreach($operacao->gestores as $gestor)
                        <option value="{{ $gestor->id }}" data-operacao="{{ $operacao->id }}">
                            {{ $gestor->nome }}
                        </option>
                    @endforeach
                </optgroup>
                @endforeach
            </select>

        </div>

        <!-- Operador -->
        <div class="flex items-center gap-2 flex-1">
            <label for="operator" class="text-gray-700 font-semibold whitespace-nowrap">Operador:</label>
            <select id="operatorName"
                class="min-w-[180px] border border-gray-300 bg-white rounded-lg px-3 py-2 text-sm text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option value="">Selecione um operador</option>
                @foreach($operacoes as $operacao)
                @foreach($operacao->gestores as $gestor)
                    <optgroup label="{{ $gestor->nome }}">
                        @foreach($gestor->operadores as $operador)
                            <option value="{{ $operador->id }}" data-gestor="{{ $gestor->id }}">
                                {{ $operador->nome }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            @endforeach
            </select>

        </div>
    </div>
</div>

