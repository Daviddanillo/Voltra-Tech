// Funções usadas em várias páginas: contador, frete, ordenação e cupom

// Tabela de frete por região (RN06)
const tabelaFrete = {
  'Distrito Federal': 15,
  'Centro-Oeste': 25,
  'Sudeste e Sul': 35,
  'Norte e Nordeste': 45
};

// Formata número como dinheiro: 1234.5 -> "R$ 1.234,50"
function formatarDinheiro(valor) {
  return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// Frete grátis quando o subtotal passa de R$ 1.000 (RN07)
function calcularFrete(regiao, subtotal) {
  if (subtotal > 1000) {
    return 0;
  }
  return tabelaFrete[regiao];
}

// Contador das ofertas do dia: mostra quanto falta até a meia-noite (RN13)
function atualizarContador() {
  const agora = new Date();
  const meiaNoite = new Date();
  meiaNoite.setHours(24, 0, 0, 0);

  const segundosRestantes = Math.floor((meiaNoite - agora) / 1000);
  const horas = Math.floor(segundosRestantes / 3600);
  const minutos = Math.floor((segundosRestantes % 3600) / 60);
  const segundos = segundosRestantes % 60;

  document.getElementById('contador').textContent =
    String(horas).padStart(2, '0') + ':' + String(minutos).padStart(2, '0') + ':' + String(segundos).padStart(2, '0');
}

// Só liga o contador se a página tiver um
if (document.getElementById('contador')) {
  atualizarContador();
  setInterval(atualizarContador, 1000);
}

// Catálogo: ao trocar a ordenação, envia o formulário de filtros sozinho
const campoOrdem = document.getElementById('ordem');
if (campoOrdem) {
  campoOrdem.addEventListener('change', function () {
    document.getElementById('filtros').submit();
  });
}

// Página inicial: copia o cupom e avisa o usuário
const botaoCupom = document.getElementById('copiar-cupom');
if (botaoCupom) {
  botaoCupom.addEventListener('click', function () {
    navigator.clipboard.writeText('BEMVINDO5');
    botaoCupom.textContent = 'Cupom copiado!';
  });
}

// Página do produto: calcula o frete pela região e pela quantidade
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
