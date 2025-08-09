document.addEventListener("DOMContentLoaded", async () => {
  const metasKey = "metasOperacao";

  /* Selects usados nos filtros */
  const selectOperacao = document.getElementById("operation");
  const selectSupervisor = document.getElementById("managerName");
  const selectOperador = document.getElementById("operatorName");
  /* Icones Carregados */

  const indicadoresKey = ['tma', 'tmia', 'qualidade', 'retencao', 'nps', 'upgrade'];

  /* ========================================================================= */
  /* Aqui fica o filtro dos selects do dashboard */
  selectOperacao.addEventListener("change", (e) => {
    const operacaoId = e.target.value;
    selectSupervisor.value = "";
    selectOperador.value = "";
    // Mostrando apenas gestores daquela operação
    selectSupervisor.querySelectorAll("option").forEach(opt => {
      opt.hidden = !opt.dataset.operacao || opt.dataset.operacao !== operacaoId;
    });
  });
  selectSupervisor.addEventListener("change", (e) => {
    const gestorId = e.target.value;
    selectOperador.value = "";
    //Mostrando os operadores daquele gestor
    selectOperador.querySelectorAll("option").forEach(opt => {
      opt.hidden = !opt.dataset.gestor || opt.dataset.gestor !== gestorId;
    });
  });
  /* Ao escolher o operador atualizar os dados do Dashboard */
  selectOperador.addEventListener("change", (e) => {
    const operadorId = parseInt(e.target.value);
    if (!operadorId) return;
    mostrarResultadosOperador(operadorId);
    atualizarGraficoComparativo(operadorId);
    comparativoOperadres(operadorId);

  });
  /* ========================================================================= */
  //Funções de atualização dos indicadores por operador
  async function mostrarResultadosOperador(operadorId) {
    if (!operadorId) return;
    // Indicadores disponíveis no sistema
    const nomesIndicadores = ['tma', 'tmia', 'qualidade', 'retencao', 'nps', 'upgrade'];
    // Primeiro limpa a interface com "--"
    nomesIndicadores.forEach(nome => {
      const span = document.getElementById(nome.toLowerCase());
      if (span) span.textContent = "--";
    });

    // Fazer o try para tentar buscar os resultados do operador na tabela indicadores
    try {
      const res = await fetch(`/api/indicadores/${operadorId}`);
      if (!res.ok) throw new Error("Erro ao buscar indicadores");

      const dados = await res.json();

      // Preenche os indicadores que vierem do backend
      for (const nome of nomesIndicadores) {
        const valor = dados[nome];
        const span = document.getElementById(nome.toLowerCase());
        if (span) span.textContent = valor ?? "--";
      }
    } catch (err) {
      console.error("Erro ao carregar dados do operador ", err);
    }

  }
  /* ============================================================================ */
  /* GRAFICO DE COMPARAÇÃO */
  let monthlyChart; // variável global do Chart.js

  async function atualizarGraficoComparativo(operadorId) {
    try {
      // Buscar indicadores
      const resIndicadores = await fetch(`/api/indicadores/${operadorId}`);
      if (!resIndicadores.ok) throw new Error("Erro ao buscar indicadores");
      const indicadores = await resIndicadores.json();

      // Buscar metas (iguais para todos os operadores)
      const resMetas = await fetch(`/api/metas/1`);
      if (!resMetas.ok) throw new Error("Erro ao buscar metas");
      const metas = await resMetas.json();

      const labels = ['tma', 'tmia', 'qualidade', 'retencao', 'nps', 'upgrade'];

      // Valores reais do operador
      const valoresIndicadores = labels.map(l => {
        const val = indicadores[l];
        return val !== undefined && val !== null ? Number(val) : 0;
      });

      // Valores das metas "super"
      const valoresMetas = labels.map(l => parseFloat(metas[l]?.super ?? 0));

      // Criar ou atualizar gráfico
      if (monthlyChart) {
        monthlyChart.data.datasets[0].data = valoresIndicadores;
        monthlyChart.data.datasets[1].data = valoresMetas;
        monthlyChart.update();
      } else {
        const ctx = document.getElementById("monthlyComparisonChart").getContext("2d");
        monthlyChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: labels.map(l => l.toUpperCase()),
            datasets: [
              { label: 'Indicador', data: valoresIndicadores, backgroundColor: 'rgba(59, 130, 246, 0.6)' },
              { label: 'Meta Super', data: valoresMetas, backgroundColor: 'rgba(34, 197, 94, 0.6)' }
            ]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { position: 'top' },
              tooltip: { enabled: true },
              title: { display: false }
            },
            scales: { y: { beginAtZero: true } }
          }
        });
      }
    } catch (error) {
      console.error("Erro ao atualizar gráfico comparativo:", error);
    }
  }
  /* ============================================================================= */
  async function comparativoOperadres(operadorId) {
    // DECLARAR ICONES
    const iconGood = `<i data-feather="arrow-up-right" class="text-green-500 w-4 h-4"></i>`;
    const iconBad = `<i data-feather="arrow-down-right" class="text-red-500 w-4 h-4"></i>`;
    const iconAverage = `<i data-feather="alert-circle" class="text-yellow-500 w-4 h-4"></i>`;
    // CARREGAR ITENS QUE SERAO PREENCHIDOS NO HTML
    const operatorDiv = document.getElementById("operatorResults");
    const teamDiv = document.getElementById("teamResults");
    operatorDiv.innerHTML = "";
    teamDiv.innerHTML = "";

    try {
      // Busca os resultados do operador
      const resIndicadorOp = await fetch(`/api/indicadores/${operadorId}`);
      if (!resIndicadorOp.ok) throw new Error("Erro ao buscar indicadores do operador");
      const indicadorOp = await resIndicadorOp.json();

      // Busca lista dos operadores
      const resOperadorInfo = await fetch(`/api/operadores/${operadorId}`);
      if (!resOperadorInfo.ok) throw new Error("Erro ao carregar dados operador!");
      const operadorInfo = await resOperadorInfo.json();

      // Buscar o supervisor daquele operador
      const operadorAtual = operadorInfo.find(op => op.id === operadorId);
      if (!operadorAtual) throw new Error("Operador não encontrado!");
      const supervisorId = operadorAtual.gestor.id;
      // Criar um filtro que vai pegar todos os operadores daquele gestor
      const operadorEquipe = operadorInfo
        .filter(op => op.gestor.id === supervisorId)
        .map(op => op.id);

      // Buscar os indicadores de toda equipe do Gestor
      const indicadoresEquipe = [];
      for (const opId of operadorEquipe) {
        const resInd = await fetch(`/api/indicadores/${opId}`);
        if (resInd.ok) {
          const ind = await resInd.json();
          indicadoresEquipe.push(ind);
        }
      }

      // Calacula a media da equipe do gestor
      const mediaEquipe = {};
      indicadoresKey.forEach(key => {
        const soma = indicadoresEquipe.reduce((acc, ind) => acc + (Number(ind[key]) || 0), 0);
        mediaEquipe[key] = (soma / indicadoresEquipe.length).toFixed(2);
      });

      // EXIBIR OS RESULTADOS
      indicadoresKey.forEach(key => {
        const opValue = Number(indicadorOp[key]) || 0;
        const teamValue = Number(mediaEquipe[key]) || 0;
        const diff = opValue - teamValue;
        const percentDiff = teamValue ? ((diff / teamValue) * 100).toFixed(1) : 0;

        let icon = iconAverage;
        if (percentDiff > 5) icon = iconGood;
        else if (percentDiff < -5) icon = iconBad;

        // Resultados do operador
        operatorDiv.innerHTML += `
        <div class="flex justify-between items-center">
          <span class="font-medium">${key.toUpperCase()}:</span>
          <div class="flex items-center gap-2">
            <span>${opValue}</span>
            ${icon}
            <span class="text-xs text-gray-500">${percentDiff > 0 ? '+' : ''}${percentDiff}%</span>
          </div>
        </div>
      `;
        // Resultados da equipe
        teamDiv.innerHTML += `
        <div class="flex justify-between items-center">
          <span class="font-medium">${key.toUpperCase()}:</span>
          <span>${teamValue}</span>
        </div>
      `;
      });
      // Atualiza ícones feather
      if (window.feather) feather.replace();

    } catch (error) {
      console.error("Erro ao atualizar comparativo operador vs equipe:", error);
    }
  }
});


