document.addEventListener("DOMContentLoaded", async () => {

  // Carregar as metas do banco
  const metas = {};
  try {
    const res = await fetch(`/api/metas/1`);
    if (!res.ok) throw new Error('Falha ao carregar metas');
    const metasObj = await res.json();

    // Criar um array das metas
    Object.keys(metasObj).forEach(indicador => {
      metas[indicador] = {
        id: metasObj[indicador].id || null, // pode não existir o ID
        basica: metasObj[indicador].basica,
        meta: metasObj[indicador].meta,
        super: metasObj[indicador].super
      };
    });
  } catch (error) {
    console.error(error);
  }

  // Declarando os icones usados
  const iconMap = {
    basica: `<i data-feather="flag" class="text-gray-400 w-4 h-4"></i>`,
    meta: `<i data-feather="target" class="text-blue-500 w-4 h-4"></i>`,
    super: `<i data-feather="star" class="text-yellow-400 w-4 h-4"></i>`
  };

  const orderedKeys = ["basica", "meta", "super"];

  const goalsList = document.getElementById("goalsList");
  goalsList.innerHTML = "";
  // Adicionando os cards
  for (const indicador in metas) {
    const meta = metas[indicador];

    let metasHTML = "";

    for (const key of orderedKeys) {
      const value = meta[key];

      metasHTML += `
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            ${iconMap[key]}
            <span class="capitalize">${key}</span>
          </div>
          <span 
            class="editable-value cursor-pointer text-gray-700 hover:text-blue-500" 
            data-indicador="${indicador}" 
            data-tipo="${key}"
          >
            ${value}
          </span>
        </div>
      `;
    }

    goalsList.innerHTML += `
      <div class="border rounded-lg shadow-sm p-4 bg-gray-50">
        <h5 class="text-md font-semibold text-gray-700 mb-3">${indicador}</h5>
        <div class="flex flex-col gap-2 text-sm text-gray-800">
          ${metasHTML}
        </div>
      </div>
    `;
  }

  if (window.feather) feather.replace();

  // Edição inline + persistência com confirmação
  document.addEventListener("click", function (e) {
    if (e.target.classList.contains("editable-value")) {
      const span = e.target;
      const currentValue = span.textContent;
      const indicador = span.dataset.indicador;
      const tipo = span.dataset.tipo;

      const input = document.createElement("input");
      input.type = "text";
      input.value = currentValue;
      input.className = "border rounded px-2 py-1 text-sm w-24 text-gray-800";

      input.addEventListener("blur", async () => {
        const novoValor = input.value.trim();
        const antigoValor = metas[indicador][tipo];

        if (novoValor !== antigoValor) {
          const confirmar = confirm(`Salvar alteração de ${antigoValor} para ${novoValor} em ${tipo} de ${indicador}?`);
          if (confirmar) {
            try {
              // Atualiza via API usando PUT
              // Usa o id salvo em metas, se não tiver, avisa erro
              const metaId = metas[indicador].id;
              if (!metaId) throw new Error("ID da meta não encontrado para atualizar.");

              const res = await fetch(`/api/metas/1`, {
                method: 'PUT',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json'
                },
                body: JSON.stringify({ [tipo]: novoValor })
              });

              if (!res.ok) throw new Error('Erro ao salvar no servidor');

              // Atualiza local e na tela
              metas[indicador][tipo] = novoValor;
              span.textContent = novoValor;
            } catch (err) {
              alert('Erro ao salvar alteração: ' + err.message);
              span.textContent = antigoValor; // volta ao original
            }
          } else {
            // Cancelou, volta ao valor antigo
            span.textContent = antigoValor;
          }
        } else {
          // Valor não mudou, mantém
          span.textContent = antigoValor;
        }

        span.classList.remove("hidden");
        input.remove();
      });

      input.addEventListener("keydown", (ev) => {
        if (ev.key === "Enter") input.blur();
        if (ev.key === "Escape") {
          span.textContent = currentValue;
          span.classList.remove("hidden");
          input.remove();
        }
      });

      span.classList.add("hidden");
      span.parentNode.appendChild(input);
      input.focus();
      input.select();
    }
  });
});
