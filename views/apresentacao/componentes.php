<!-- Galeria viva: tudo abaixo usa as classes reais do site, então muda junto com ele -->
<p class="small texto-cinza mb-4">O cabeçalho e o rodapé desta página são os componentes reais. Cada bloco indica a classe e o arquivo de origem.</p>

<section class="mb-5">
  <h2 class="h5 fw-bold">Cores</h2>
  <p class="small texto-cinza">Variáveis do <code>:root</code> em <code>assets/css/style.css</code></p>
  <?php $cores = ['--marca' => 'Carvão da marca', '--marca-escuro' => 'Carvão claro', '--destaque' => 'Azul de ação',
                  '--destaque-escuro' => 'Azul hover e texto', '--destaque-claro' => 'Azul sobre carvão', '--escuro' => 'Texto',
                  '--cinza' => 'Texto de apoio', '--cinza-claro' => 'Texto sobre carvão', '--fundo' => 'Fundo da página',
                  '--borda' => 'Bordas', '--verde' => 'Economia', '--verde-claro' => 'Fundo de economia', '--vermelho' => 'Erro e favorito']; ?>
  <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
    <?php foreach ($cores as $variavel => $uso) { ?>
      <div class="col">
        <div class="border" style="height: 64px; background: var(<?= $variavel ?>)"></div>
        <code class="small d-block mt-1"><?= $variavel ?></code>
        <span class="small texto-cinza"><?= $uso ?></span>
      </div>
    <?php } ?>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Tipografia</h2>
  <p class="small texto-cinza">Chakra Petch em títulos e preços, Figtree no resto (<code>assets/css/style.css</code>)</p>
  <div class="painel p-4">
    <p class="h2 fw-bold">Título de página <code class="fs-6">h1.h2</code></p>
    <p class="h5 fw-bold">Título de painel <code class="fs-6">h2.h5</code></p>
    <p>Texto do corpo em Figtree, 1rem.</p>
    <p class="small texto-cinza">Texto de apoio <code>.small .texto-cinza</code></p>
    <p class="preco mb-0">R$ 1.799,10 <code class="fs-6">.preco</code></p>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Botões</h2>
  <p class="small texto-cinza">Bootstrap <code>.btn</code> com as cores da marca (<code>assets/css/style.css</code>)</p>
  <div class="painel p-4 d-flex flex-wrap align-items-center gap-2">
    <button type="button" class="btn btn-primary">Primário</button>
    <button type="button" class="btn btn-outline-primary">Contorno</button>
    <button type="button" class="btn btn-destaque">Destaque</button>
    <button type="button" class="btn btn-destaque btn-lg">Grande</button>
    <button type="button" class="btn btn-primary btn-sm">Pequeno</button>
    <button type="button" class="btn btn-destaque" disabled>Desabilitado</button>
    <!-- avisar() é a mesma função que o carrinho usa (assets/js/carrinho.js) -->
    <button type="button" class="btn btn-outline-primary" onclick="avisar('Exemplo de aviso')">Mostrar aviso</button>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Selos e etapas do pedido</h2>
  <p class="small texto-cinza"><code>.selo-frete</code>, <code>.spec</code> e <code>.texto-desconto</code> do card de produto; etapas como em <code>views/componentes/pedido_resumo.php</code></p>
  <div class="painel p-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
      <span class="badge selo-frete">10% off</span>
      <span class="spec">AM5</span>
      <span class="spec">750 W</span>
      <span class="texto-desconto">-15%</span>
    </div>
    <!-- Mesmo trecho das etapas de views/componentes/pedido_resumo.php, com um pedido de exemplo no status "Pago" -->
    <?php $etapas = ['Recebido', 'Pago', 'Enviado', 'Entregue']; $etapa_atual = 1; ?>
    <ol class="list-unstyled row row-cols-2 row-cols-md-4 g-2 mb-0">
      <?php foreach ($etapas as $i => $etapa) { ?>
        <li class="col">
          <div class="p-2 border text-center <?= $i == $etapa_atual ? 'bg-destaque text-white fw-bold' : ($i < $etapa_atual ? 'texto-destaque' : 'texto-cinza') ?>"
            <?= $i == $etapa_atual ? 'aria-current="step"' : '' ?>>
            <?= escapar($etapa) ?>
          </div>
        </li>
      <?php } ?>
    </ol>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Card de produto</h2>
  <p class="small texto-cinza"><code>.card-produto</code> em <code>views/componentes/card_produto.php</code>: em oferta, normal e sem estoque</p>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($exemplos as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Formulário</h2>
  <p class="small texto-cinza">Campos do Bootstrap dentro de <code>.painel</code>, como em <code>views/admin.php</code> e <code>views/carrinho.php</code></p>
  <form class="painel p-4" onsubmit="return false">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="exemplo-nome" class="form-label">Nome</label>
        <input type="text" id="exemplo-nome" class="form-control" placeholder="Seu nome">
      </div>
      <div class="col-md-6">
        <label for="exemplo-regiao" class="form-label">Região</label>
        <select id="exemplo-regiao" class="form-select">
          <option>Distrito Federal</option>
          <option>Centro-Oeste</option>
        </select>
      </div>
      <div class="col-md-6">
        <p class="form-label mb-1">Pagamento</p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exemplo-pagamento" id="exemplo-pix" checked>
          <label class="form-check-label" for="exemplo-pix">Pix</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exemplo-pagamento" id="exemplo-cartao">
          <label class="form-check-label" for="exemplo-cartao">Cartão</label>
        </div>
      </div>
      <div class="col-md-6">
        <label for="exemplo-imagem" class="form-label">Imagem</label>
        <input type="file" id="exemplo-imagem" class="form-control">
      </div>
      <div class="col-12">
        <label for="exemplo-descricao" class="form-label">Descrição</label>
        <textarea id="exemplo-descricao" class="form-control" rows="2"></textarea>
      </div>
      <div class="col-md-6 d-flex align-items-center gap-2">
        <!-- Campo calculado: o JavaScript escreve o valor e o cliente só lê -->
        <label for="exemplo-total" class="fw-semibold">Total</label>
        <input type="text" id="exemplo-total" class="form-control-plaintext w-auto fw-bold" value="R$ 1.814,10" readonly>
      </div>
    </div>
  </form>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Tabela</h2>
  <p class="small texto-cinza"><code>.table</code> dentro de <code>.painel</code>, como em <code>views/admin.php</code></p>
  <div class="painel p-3 table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Produto</th><th>Quantidade</th><th class="text-end">Preço</th></tr></thead>
      <tbody>
        <tr><td>Processador</td><td>1</td><td class="text-end">R$ 1.299,00</td></tr>
        <tr><td>Memória</td><td>2</td><td class="text-end">R$ 498,00</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Alertas e barras de progresso</h2>
  <p class="small texto-cinza"><code>.alert</code> como em <code>views/conta.php</code>; <code>.progress</code> do carrinho e <code>.barra-estoque</code> do card</p>
  <div class="alert alert-success">Pedido registrado.</div>
  <div class="alert alert-danger">E-mail ou senha incorretos.</div>
  <div class="alert alert-info">Entre ou crie sua conta para finalizar a compra.</div>
  <div class="painel p-4">
    <p class="small mb-1">Faltam R$ 300,00 para o frete grátis</p>
    <div class="progress mb-3" style="height: 6px"><div class="progress-bar bg-success" style="width: 70%"></div></div>
    <p class="small mb-1">Restam só 8 unidades</p>
    <div class="barra-estoque"><div style="width: 40%"></div></div>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Navegação</h2>
  <p class="small texto-cinza">Migalha <code>.breadcrumb</code> das páginas internas e abas <code>.nav-tabs</code> desta página</p>
  <div class="painel p-4">
    <nav aria-label="Caminho">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="index.php">Início</a></li>
        <li class="breadcrumb-item"><a href="catalogo.php">Todos os produtos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Produto</li>
      </ol>
    </nav>
    <ul class="nav nav-tabs">
      <li class="nav-item"><a class="nav-link active" href="#" aria-current="page">Descrição</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Especificações</a></li>
    </ul>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Painel e bloco escuro</h2>
  <p class="small texto-cinza"><code>.painel</code> em todas as páginas; <code>.hero-build</code>, com o canto cortado, só no banner de <code>views/home.php</code></p>
  <div class="row g-3">
    <div class="col-md-6">
      <div class="painel p-4 h-100">
        <h3 class="h5 fw-bold">Painel</h3>
        <p class="mb-0">Fundo branco, sem sombra, usado em formulários, tabelas e resumos.</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="hero-build p-4 h-100">
        <h3 class="h5 fw-bold">Bloco escuro</h3>
        <p class="mb-0">Carvão com o canto cortado, o único lugar da marca com esse corte junto da faixa de ofertas.</p>
      </div>
    </div>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Ranking</h2>
  <p class="small texto-cinza"><code>ol.ranking</code> com <code>.posicao</code>, de <code>views/home.php</code></p>
  <ol class="ranking painel list-unstyled mb-0">
    <li class="d-flex align-items-center gap-3 p-3 border-bottom"><span class="posicao">1</span> <span class="fw-semibold">Produto mais vendido</span></li>
    <li class="d-flex align-items-center gap-3 p-3"><span class="posicao">2</span> <span class="fw-semibold">Segundo mais vendido</span></li>
  </ol>
</section>
