// Gera o print real e o wireframe das 14 páginas e roda o teste de fumaça da compra.
// Uso: com o site em http://localhost:8000, rode "cd tools && npm install && node wireframes.js"
// Atenção: cada execução faz 1 compra de teste como cliente@voltra.test (pedido novo e baixa de estoque).
const { chromium } = require('playwright');
const assert = require('assert');
const fs = require('fs');
const path = require('path');

const BASE = process.env.BASE || 'http://localhost:8000/';
const PASTA = path.join(__dirname, '..', 'assets', 'img', 'wireframes');
const CSS = path.join(__dirname, 'wireframe.css');
const paginas = [];

function dinheiro(valor) {
  return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// Abre a página, salva o print real, injeta o CSS de wireframe, troca textos por barras e fotos por caixa com X e salva de novo
async function fotografar(page, slug, titulo, url, preparar) {
  await page.goto(BASE + url, { waitUntil: 'networkidle' });
  if (preparar) {
    await preparar(page);
  }
  await page.screenshot({ path: path.join(PASTA, slug + '-real.jpg'), type: 'jpeg', quality: 70, fullPage: true });

  await page.addStyleTag({ path: CSS });
  await page.evaluate(function () {
    // Cada trecho de texto ganha um <span class="wf-texto">, que o CSS pinta como barra cinza
    const andador = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    const textos = [];
    while (andador.nextNode()) {
      const no = andador.currentNode;
      if (no.textContent.trim() && !no.parentElement.closest('script, style, option, select, title')) {
        textos.push(no);
      }
    }
    textos.forEach(function (no) {
      const barra = document.createElement('span');
      barra.className = 'wf-texto';
      no.replaceWith(barra);
      barra.appendChild(no);
    });

    document.querySelectorAll('img').forEach(function (img) {
      const caixa = img.getBoundingClientRect();
      if (caixa.width == 0) {
        return;
      }
      const svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none" width="' + caixa.width + '" height="' + caixa.height + '" style="display:inline-block;vertical-align:middle;flex-shrink:0">'
        + '<rect x="0.5" y="0.5" width="99" height="99" fill="#e6e6e6" stroke="#d0d0d0" vector-effect="non-scaling-stroke"/>'
        + '<path d="M0 0L100 100M100 0L0 100" stroke="#cfcfcf" vector-effect="non-scaling-stroke"/></svg>';
      img.outerHTML = svg;
    });
  });
  await page.screenshot({ path: path.join(PASTA, slug + '-wireframe.png'), fullPage: true });

  paginas.push({ slug: slug, titulo: titulo, url: url });
  console.log('ok', slug);
}

async function entrar(page, email) {
  await page.goto(BASE + 'conta.php');
  await page.fill('#login-email', email);
  await page.fill('#login-senha', 'voltra2026');
  await Promise.all([page.waitForNavigation(), page.click('form:has(#login-email) button[type="submit"]')]);
}

// Escolhe peças que combinam: o primeiro processador, uma placa-mãe do mesmo soquete e a fonte mais forte
async function escolherPecas(page) {
  await page.evaluate(function () {
    function escolher(select, opcao) {
      if (opcao) {
        select.value = opcao.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }
    const cpu = document.querySelector('#processadores option[value]:not([value=""])');
    document.querySelectorAll('.peca').forEach(function (select) {
      const opcoes = Array.from(select.querySelectorAll('option')).filter(function (opcao) {
        return opcao.value != '';
      });
      if (select.id == 'placas-mae') {
        escolher(select, opcoes.find(function (opcao) { return opcao.dataset.soquete == cpu.dataset.soquete; }));
      } else if (select.id == 'fontes') {
        escolher(select, opcoes.sort(function (a, b) { return b.dataset.potencia - a.dataset.potencia; })[0]);
      } else {
        escolher(select, opcoes[0]);
      }
    });
  });
  await page.waitForTimeout(300); // espera a transição de cor do botão que acabou de ser liberado
}

async function main() {
  fs.mkdirSync(PASTA, { recursive: true });
  const browser = await chromium.launch();
  const opcoes = { viewport: { width: 1280, height: 800 }, locale: 'pt-BR' };

  // Visitante: página de entrar (logado, ela redireciona)
  const visitante = await browser.newContext(opcoes);
  const pv = await visitante.newPage();
  await fotografar(pv, 'inicio', 'Início', 'index.php');
  await fotografar(pv, 'catalogo', 'Catálogo', 'catalogo.php');
  await fotografar(pv, 'conta', 'Entrar ou cadastrar', 'conta.php');

  // Cliente: favoritos, produto, carrinho, montador, compra e pedidos
  const cliente = await browser.newContext(opcoes);
  const pc = await cliente.newPage();
  await entrar(pc, 'cliente@voltra.test');
  await pc.evaluate(function () {
    localStorage.setItem('favoritos', JSON.stringify([1, 2, 5, 3]));
    localStorage.removeItem('carrinho');
  });
  await fotografar(pc, 'favoritos', 'Favoritos', 'catalogo.php?favoritos=1');
  await fotografar(pc, 'produto', 'Produto', 'produto.php?id=1');

  // Põe 1 produto no carrinho pelo botão da página do produto
  await pc.goto(BASE + 'produto.php?id=1');
  await pc.click('#comprar-produto');
  await fotografar(pc, 'carrinho', 'Carrinho', 'carrinho.php');

  // Teste 1: o Total do carrinho bate com a conta (Pix 10% + frete da região)
  const carrinho = await pc.evaluate(function () { return JSON.parse(localStorage.getItem('carrinho')); });
  const subtotal = carrinho.reduce(function (soma, item) { return soma + item.preco * item.quantidade; }, 0);
  const frete = subtotal > 1000 ? 0 : 15; // região padrão: Distrito Federal
  const esperado = dinheiro(subtotal - subtotal * 0.1 + frete);
  assert.strictEqual(await pc.inputValue('#resumo-total'), esperado, 'Total do carrinho não bate com a conta');
  console.log('teste 1: total do carrinho', esperado);

  // Finaliza a compra (Pix) e vai para a confirmação
  await Promise.all([pc.waitForURL(/finalizar\.php/), pc.click('#carrinho-cheio button[type="submit"]')]);
  const link = await pc.getAttribute('a[href^="pedidos.php?id="]', 'href');
  const numero = link.split('=')[1];
  await fotografar(pc, 'pedido-confirmado', 'Pedido confirmado', 'finalizar.php');

  // Teste 2 e 3: o pedido aparece em "Meus pedidos" com o status inicial Recebido
  await pc.goto(BASE + 'pedidos.php');
  const linha = pc.locator('tr', { has: pc.locator('a[href="pedidos.php?id=' + numero + '"]') });
  assert.strictEqual(await linha.count(), 1, 'Pedido ' + numero + ' não aparece em Meus pedidos');
  console.log('teste 2: pedido', numero, 'em Meus pedidos');
  assert.ok((await linha.innerText()).includes('Recebido'), 'Status inicial não é Recebido');
  console.log('teste 3: status inicial Recebido');

  await fotografar(pc, 'meus-pedidos', 'Meus pedidos', 'pedidos.php');
  await fotografar(pc, 'pedido', 'Detalhe do pedido', 'pedidos.php?id=2');
  await fotografar(pc, 'montador', 'Voltra Build (montador)', 'montador.php', escolherPecas);

  // Administrador
  const admin = await browser.newContext(opcoes);
  const pa = await admin.newPage();
  await entrar(pa, 'admin@voltra.test');
  await fotografar(pa, 'admin', 'Admin: produtos', 'admin.php');
  await fotografar(pa, 'admin-pedidos', 'Admin: pedidos', 'admin_pedidos.php');
  await fotografar(pa, 'admin-pedido', 'Admin: detalhe do pedido', 'admin_pedidos.php?id=2');
  await fotografar(pv, 'apresentacao', 'Apresentação do projeto', 'apresentacao.php');

  // Lista lida pela aba Wireframes de apresentacao.php, na ordem de navegação do site
  const ordem = ['inicio', 'catalogo', 'favoritos', 'produto', 'carrinho', 'montador', 'conta', 'pedido-confirmado',
                 'meus-pedidos', 'pedido', 'admin', 'admin-pedidos', 'admin-pedido', 'apresentacao'];
  paginas.sort(function (a, b) { return ordem.indexOf(a.slug) - ordem.indexOf(b.slug); });
  fs.writeFileSync(path.join(PASTA, 'paginas.json'), JSON.stringify(paginas, null, 2) + '\n');
  await browser.close();
  console.log(paginas.length, 'páginas em', PASTA);
}

main().catch(function (erro) {
  console.error(erro);
  process.exit(1);
});
