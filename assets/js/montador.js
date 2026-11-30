const selects = document.querySelectorAll('.peca');
const botaoMontagem = document.getElementById('adicionar-montagem');

// Junta as peças escolhidas num objeto: { processadores: opção, fontes: opção, ... }
function lerMontagem() {
  const montagem = {};
  selects.forEach(function (select) {
    if (select.value != '') {
      montagem[select.id] = select.selectedOptions[0];
    }
  });
  return montagem;
}

// A fonte precisa de 20% de folga sobre o consumo das peças
function verificarCompatibilidade(montagem, consumo) {
  const problemas = [];
  const cpu = montagem['processadores'];
  const placa = montagem['placas-mae'];
  const fonte = montagem['fontes'];

  if (cpu && placa && cpu.dataset.soquete != placa.dataset.soquete) {
    problemas.push('Soquete incompatível: o processador é ' + cpu.dataset.soquete + ' e a placa-mãe é ' + placa.dataset.soquete + '.');
  }
  if (fonte && Number(fonte.dataset.potencia) < consumo * 1.2) {
    problemas.push('Fonte fraca: sua montagem precisa de pelo menos ' + Math.ceil(consumo * 1.2) + ' W.');
  }
  return problemas;
}

function atualizarMontagem() {
  const montagem = lerMontagem();
  const lista = document.getElementById('lista-montagem');
  const faltando = [];
  let total = 0;
  let consumo = 0;

  lista.innerHTML = '';
  selects.forEach(function (select) {
    const opcao = montagem[select.id];
    if (!opcao) {
      if (select.required) {
        faltando.push(select.dataset.nome.toLowerCase());
      }
      return;
    }
    total = total + Number(opcao.dataset.preco);
    consumo = consumo + Number(opcao.dataset.consumo);

    const linha = document.createElement('tr');
    linha.innerHTML = '<td></td><td class="text-end text-nowrap">' + formatarDinheiro(Number(opcao.dataset.preco)) + '</td>';
    linha.querySelector('td').textContent = opcao.dataset.nome;
    lista.appendChild(linha);
  });

  const problemas = verificarCompatibilidade(montagem, consumo);
  mostrarEnergia(montagem, consumo, problemas);

  document.getElementById('total-montagem').textContent = formatarDinheiro(total * 0.9);
  document.getElementById('parcelas-montagem').textContent = 'ou ' + formatarDinheiro(total) + ' em 12x de ' + formatarDinheiro(total / 12);

  botaoMontagem.disabled = faltando.length > 0 || problemas.length > 0;
  const falta = document.getElementById('falta-montagem');
  if (faltando.length > 0) {
    falta.textContent = 'Falta escolher: ' + faltando.join(', ');
  } else if (problemas.length > 0) {
    falta.textContent = 'Corrija as incompatibilidades para continuar.';
  } else {
    falta.textContent = '';
  }
}

function mostrarEnergia(montagem, consumo, problemas) {
  const fonte = montagem['fontes'];
  const potencia = fonte ? Number(fonte.dataset.potencia) : 0;
  const barra = document.getElementById('barra-consumo');
  const avisos = document.getElementById('avisos-montagem');

  document.getElementById('texto-consumo').textContent = potencia ? consumo + ' W de ' + potencia + ' W' : consumo + ' W';
  barra.style.width = potencia ? Math.min(consumo / potencia * 100, 100) + '%' : '0%';
  barra.classList.toggle('bg-danger', problemas.length > 0);

  avisos.innerHTML = '';
  problemas.forEach(function (problema) {
    const item = document.createElement('p');
    item.className = 'text-danger mb-1';
    item.innerHTML = '<i class="bi bi-x-circle"></i> ';
    item.append(problema); // append entra como texto, igual ao textContent
    avisos.appendChild(item);
  });
  if (problemas.length == 0 && montagem['processadores'] && montagem['placas-mae'] && fonte) {
    const item = document.createElement('p');
    item.className = 'texto-economia mb-0';
    item.innerHTML = '<i class="bi bi-check-circle"></i> ';
    item.append('Soquete ' + montagem['processadores'].dataset.soquete + ' confere e a fonte tem folga.');
    avisos.appendChild(item);
  }
}

selects.forEach(function (select) {
  select.addEventListener('change', atualizarMontagem);
});

// Usa a mesma função do carrinho, que já confere o estoque de cada peça
botaoMontagem.addEventListener('click', function () {
  const montagem = lerMontagem();
  Object.values(montagem).forEach(function (opcao) {
    adicionarAoCarrinho(opcao, 1);
  });
  window.location.href = 'carrinho.php';
});

atualizarMontagem();
