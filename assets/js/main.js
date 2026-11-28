const tabelaFrete = { 'Distrito Federal': 15, 'Centro-Oeste': 25, 'Sudeste e Sul': 35, 'Norte e Nordeste': 45 };

function formatarDinheiro(valor) {
  return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// Acima de R$ 1.000 o frete é grátis
function calcularFrete(regiao, subtotal) {
  if (subtotal > 1000) {
    return 0;
  }
  return tabelaFrete[regiao];
}

// As ofertas do dia acabam à meia-noite
function atualizarContador() {
  const agora = new Date();
  const meiaNoite = new Date();
  meiaNoite.setHours(24, 0, 0, 0);

  const segundosRestantes = Math.floor((meiaNoite - agora) / 1000);
  const horas = Math.floor(segundosRestantes / 3600);
  const minutos = Math.floor((segundosRestantes % 3600) / 60);
  const segundos = segundosRestantes % 60;

  // Cada número ganha um zero à esquerda (7 vira "07") e eles são unidos com ":"
  document.getElementById('contador').textContent = [horas, minutos, segundos].map(function (numero) {
    return String(numero).padStart(2, '0');
  }).join(':');
}

if (document.getElementById('contador')) {
  atualizarContador();
  setInterval(atualizarContador, 1000);
}

// No catálogo, reordena assim que o usuário troca a opção
const campoOrdem = document.getElementById('ordem');
if (campoOrdem) {
  campoOrdem.addEventListener('change', function () {
    document.getElementById('filtros').submit();
  });
}

const botaoCupom = document.getElementById('copiar-cupom');
if (botaoCupom) {
  botaoCupom.addEventListener('click', function () {
    navigator.clipboard.writeText('BEMVINDO5');
    botaoCupom.textContent = 'Cupom copiado!';
  });
}

// Na página do produto, o frete muda com a região e com a quantidade
const campoRegiao = document.getElementById('regiao-frete');

function mostrarFreteProduto() {
  if (campoRegiao.value == '') {
    return;
  }
  const preco = Number(campoRegiao.dataset.preco);
  const quantidade = Number(document.getElementById('quantidade').value);
  const frete = calcularFrete(campoRegiao.value, preco * quantidade);
  const resultado = document.getElementById('resultado-frete');

  if (frete == 0) {
    resultado.innerHTML = campoRegiao.value + ': <strong class="texto-economia">frete grátis</strong>';
  } else {
    resultado.textContent = campoRegiao.value + ': ' + formatarDinheiro(frete);
  }
}

if (campoRegiao) {
  campoRegiao.addEventListener('change', mostrarFreteProduto);
  document.getElementById('quantidade').addEventListener('input', mostrarFreteProduto);
}

// Avisa o erro antes de enviar. O servidor confere de novo, porque o JS pode ser desligado.
const formCadastro = document.getElementById('form-cadastro');
if (formCadastro) {
  formCadastro.addEventListener('submit', function (evento) {
    const senha = document.getElementById('senha').value;
    const confirmacao = document.getElementById('confirmacao').value;
    const aviso = document.getElementById('erro-cadastro');
    let erro = '';

    if (senha.length < 8) {
      erro = 'A senha precisa ter pelo menos 8 caracteres.';
    } else if (senha != confirmacao) {
      erro = 'As senhas não são iguais.';
    }

    if (erro != '') {
      evento.preventDefault();
      aviso.textContent = erro;
      aviso.classList.remove('d-none');
    }
  });
}

// Painel: pede confirmação antes de excluir um produto
document.querySelectorAll('.form-excluir').forEach(function (form) {
  form.addEventListener('submit', function (evento) {
    if (!confirm('Excluir "' + form.dataset.nome + '"? Essa ação não pode ser desfeita.')) {
      evento.preventDefault();
    }
  });
});

// Favoritos: a lista de ids fica salva no navegador, como o carrinho
function lerFavoritos() {
  return JSON.parse(localStorage.getItem('favoritos')) || [];
}

function mostrarFavoritos() {
  const favoritos = lerFavoritos();
  document.getElementById('favoritos-qtd').textContent = favoritos.length;
  document.querySelectorAll('.btn-favorito').forEach(function (botao) {
    const favorito = favoritos.includes(Number(botao.dataset.id));
    botao.classList.toggle('ativo', favorito);
    botao.setAttribute('aria-pressed', favorito);
    botao.innerHTML = favorito ? '<i class="bi bi-heart-fill"></i>' : '<i class="bi bi-heart"></i>';
  });
}

document.querySelectorAll('.btn-favorito').forEach(function (botao) {
  botao.addEventListener('click', function () {
    const id = Number(botao.dataset.id);
    let favoritos = lerFavoritos();
    if (favoritos.includes(id)) {
      favoritos = favoritos.filter(function (item) {
        return item != id;
      });
    } else {
      favoritos.push(id);
    }
    localStorage.setItem('favoritos', JSON.stringify(favoritos));
    mostrarFavoritos();
  });
});

mostrarFavoritos();

// Página de favoritos: o catálogo traz todos os produtos e aqui ficam só os favoritados
const listaFavoritos = document.getElementById('lista-favoritos');
if (listaFavoritos) {
  const favoritos = lerFavoritos();
  listaFavoritos.querySelectorAll('.btn-favorito').forEach(function (botao) {
    if (!favoritos.includes(Number(botao.dataset.id))) {
      botao.closest('.col').remove();
    }
  });
  document.getElementById('total-produtos').textContent = favoritos.length == 1 ? '1 produto salvo' : favoritos.length + ' produtos salvos';
  if (favoritos.length == 0) {
    document.getElementById('sem-favoritos').classList.remove('d-none');
  }
}
