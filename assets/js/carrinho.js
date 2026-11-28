// O carrinho fica salvo no navegador (localStorage) como uma lista de produtos
let cupomAplicado = false;

function lerCarrinho() {
  return JSON.parse(localStorage.getItem('carrinho')) || [];
}

function salvarCarrinho(carrinho) {
  localStorage.setItem('carrinho', JSON.stringify(carrinho));
  atualizarCabecalho();
}

function calcularSubtotal(carrinho) {
  return carrinho.reduce(function (soma, item) {
    return soma + item.preco * item.quantidade;
  }, 0);
}

function atualizarCabecalho() {
  const carrinho = lerCarrinho();
  const quantidade = carrinho.reduce(function (soma, item) {
    return soma + item.quantidade;
  }, 0);
  document.getElementById('carrinho-qtd').textContent = quantidade;
  document.getElementById('carrinho-total').textContent = formatarDinheiro(calcularSubtotal(carrinho));
}

function avisar(mensagem) {
  document.getElementById('aviso-texto').textContent = mensagem;
  bootstrap.Toast.getOrCreateInstance(document.getElementById('aviso')).show();
}

function adicionarAoCarrinho(botao, quantidade) {
  const carrinho = lerCarrinho();
  let item = carrinho.find(function (item) {
    return item.id == botao.dataset.id;
  });

  // Produto novo no carrinho: os dados vêm dos atributos data-* do botão
  if (!item) {
    item = { id: Number(botao.dataset.id), nome: botao.dataset.nome, preco: Number(botao.dataset.preco),
             estoque: Number(botao.dataset.estoque), imagem: botao.dataset.imagem, quantidade: 0 };
    carrinho.push(item);
  }

  if (item.quantidade + quantidade > item.estoque) {
    avisar('Temos só ' + item.estoque + ' unidades deste produto.');
    return;
  }

  item.quantidade = item.quantidade + quantidade;
  salvarCarrinho(carrinho);
  mostrarAdicionado(botao);
}

// O próprio botão confirma a compra por 1,5 s e o ícone do carrinho pulsa
function mostrarAdicionado(botao) {
  if (botao.classList.contains('adicionado')) {
    return;
  }
  const textoOriginal = botao.innerHTML;
  const icone = document.getElementById('icone-carrinho');
  botao.innerHTML = '<i class="bi bi-check-lg"></i> Adicionado';
  botao.classList.add('adicionado');
  icone.classList.add('pulsar');
  setTimeout(function () {
    botao.innerHTML = textoOriginal;
    botao.classList.remove('adicionado');
    icone.classList.remove('pulsar');
  }, 1500);
}

atualizarCabecalho();

// Na página do produto, o botão principal usa a quantidade escolhida
document.querySelectorAll('.btn-comprar').forEach(function (botao) {
  botao.addEventListener('click', function () {
    let quantidade = 1;
    if (botao.id == 'comprar-produto') {
      quantidade = Number(document.getElementById('quantidade').value);
    }
    adicionarAoCarrinho(botao, quantidade);
  });
});

// ---------- Página do carrinho ----------

function mostrarCarrinho() {
  const carrinho = lerCarrinho();
  const corpo = document.getElementById('itens-carrinho');
  corpo.innerHTML = '';

  if (carrinho.length == 0) {
    document.getElementById('carrinho-cheio').classList.add('d-none');
    document.getElementById('carrinho-vazio').classList.remove('d-none');
    return;
  }

  carrinho.forEach(function (item, posicao) {
    const linha = document.createElement('tr');
    linha.innerHTML = `
      <td class="d-none d-sm-table-cell"><img src="assets/img/produtos/${item.imagem}" alt="" class="img-carrinho"></td>
      <td><span class="nome-item"></span><br>
        <button type="button" class="btn btn-link btn-sm text-danger p-0">Remover</button></td>
      <td><input type="number" class="form-control" min="1" max="${item.estoque}" value="${item.quantidade}" aria-label="Quantidade"></td>
      <td class="text-end fw-bold total-item">${formatarDinheiro(item.preco * item.quantidade)}</td>`;
    linha.querySelector('.nome-item').textContent = item.nome;

    linha.querySelector('input').addEventListener('input', function () {
      mudarQuantidade(posicao, Number(this.value), this, linha);
    });
    linha.querySelector('button').addEventListener('click', function () {
      const atual = lerCarrinho();
      atual.splice(posicao, 1);
      salvarCarrinho(atual);
      mostrarCarrinho();
    });
    corpo.appendChild(linha);
  });

  atualizarResumo();
}

function mudarQuantidade(posicao, quantidade, campo, linha) {
  const carrinho = lerCarrinho();
  const item = carrinho[posicao];

  if (quantidade > item.estoque) {
    avisar('Temos só ' + item.estoque + ' unidades deste produto.');
    quantidade = item.estoque;
    campo.value = quantidade;
  }
  if (quantidade < 1) {
    return;
  }

  item.quantidade = quantidade;
  salvarCarrinho(carrinho);
  linha.querySelector('.total-item').textContent = formatarDinheiro(item.preco * quantidade);
  atualizarResumo();
}

// Recalcula tudo sempre que algo muda: quantidade, região, pagamento ou cupom
function atualizarResumo() {
  const carrinho = lerCarrinho();
  const subtotal = calcularSubtotal(carrinho);
  const frete = calcularFrete(document.getElementById('regiao').value, subtotal);
  const pagamento = document.querySelector('input[name="pagamento"]:checked').value;

  // O Pix já tem 10% e não soma com o cupom
  let desconto = 0;
  if (pagamento == 'pix') {
    desconto = subtotal * 0.1;
  } else if (cupomAplicado) {
    desconto = subtotal * 0.05;
  }
  const total = subtotal - desconto + frete;

  document.getElementById('resumo-subtotal').textContent = formatarDinheiro(subtotal);
  document.getElementById('resumo-frete').textContent = frete == 0 ? 'Grátis' : formatarDinheiro(frete);
  document.getElementById('resumo-desconto').textContent = '- ' + formatarDinheiro(desconto);
  document.getElementById('resumo-total').textContent = formatarDinheiro(total);

  mostrarBarraFrete(subtotal);
  montarParcelas(total);
  document.getElementById('bloco-parcelas').classList.toggle('d-none', pagamento == 'pix');
  document.getElementById('campo-itens').value = JSON.stringify(carrinho);
  document.getElementById('campo-cupom').value = cupomAplicado ? 'BEMVINDO5' : '';
}

function mostrarBarraFrete(subtotal) {
  const texto = document.getElementById('texto-frete');
  const barra = document.getElementById('barra-frete');

  if (subtotal > 1000) {
    texto.textContent = 'Parabéns! Seu pedido tem frete grátis.';
    barra.style.width = '100%';
  } else {
    texto.textContent = 'Faltam ' + formatarDinheiro(1000 - subtotal) + ' para ganhar frete grátis.';
    barra.style.width = (subtotal / 1000 * 100) + '%';
  }
}

function montarParcelas(total) {
  const campo = document.getElementById('parcelas');
  const escolhida = campo.value || 1;
  campo.innerHTML = '';

  for (let vezes = 1; vezes <= 12; vezes++) {
    const opcao = document.createElement('option');
    opcao.value = vezes;
    opcao.textContent = vezes + 'x de ' + formatarDinheiro(total / vezes) + ' sem juros';
    campo.appendChild(opcao);
  }
  campo.value = escolhida;
}

function aplicarCupom() {
  const codigo = document.getElementById('cupom').value.trim().toUpperCase();
  const pagamento = document.querySelector('input[name="pagamento"]:checked').value;
  const mensagem = document.getElementById('mensagem-cupom');
  cupomAplicado = codigo == 'BEMVINDO5' && pagamento != 'pix';

  if (codigo != 'BEMVINDO5') {
    mensagem.textContent = 'Cupom inválido.';
  } else if (pagamento == 'pix') {
    mensagem.textContent = 'O cupom vale só no cartão, porque o Pix já tem 10% de desconto.';
  } else {
    mensagem.textContent = 'Cupom aplicado: 5% de desconto.';
  }
  atualizarResumo();
}

if (document.getElementById('itens-carrinho')) {
  mostrarCarrinho();

  document.getElementById('regiao').addEventListener('change', atualizarResumo);
  document.getElementById('aplicar-cupom').addEventListener('click', aplicarCupom);

  document.querySelectorAll('input[name="pagamento"]').forEach(function (opcao) {
    opcao.addEventListener('change', function () {
      if (opcao.value == 'pix' && cupomAplicado) {
        cupomAplicado = false;
        document.getElementById('mensagem-cupom').textContent = 'O cupom foi removido: ele não vale no Pix.';
      }
      atualizarResumo();
    });
  });
}
