<?php include 'views/layout/header.php'; ?>

<div class="row g-3 mb-4">
  <section class="col-lg-8">
    <div class="hero-build h-100 p-4 p-lg-5">
      <div class="row g-4 g-lg-5">
        <div class="col-md-6 d-flex flex-column justify-content-center">
          <p class="rotulo mb-3"><i class="bi bi-lightning-charge-fill"></i> Voltra Build</p>
          <h1 class="mb-3">Monte seu PC sem errar nenhuma peça</h1>
          <p class="texto-suave mb-4">Você escolhe as peças. O Voltra Build confere se o soquete encaixa e se a fonte aguenta antes de você pagar.</p>
          <div><a href="montador.php" class="btn btn-destaque btn-lg px-4">Montar meu PC</a></div>
        </div>
        <?php if (count($montagem) == 4) { ?>
          <div class="col-md-6">
            <p class="rotulo mb-1 d-none d-md-block">Montagem conferida</p>
            <?php $etapas = ['Processador', 'Placa-mãe', 'Placa de vídeo', 'Fonte']; ?>
            <?php foreach ($montagem as $i => $peca) { ?>
              <a href="produto.php?id=<?= $peca['id'] ?>" class="peca-montagem d-none d-md-flex align-items-center gap-3 py-2 text-white text-decoration-none">
                <img src="assets/img/produtos/<?= escapar($peca['imagem']) ?>" alt="">
                <span class="flex-grow-1 overflow-hidden">
                  <span class="d-block small texto-suave"><?= $etapas[$i] ?></span>
                  <span class="d-block small text-truncate"><?= escapar($peca['nome']) ?></span>
                </span>
                <span class="spec"><?= escapar($peca['soquete'] ?: ($peca['potencia_w'] ?: $peca['consumo_w']) . ' W') ?></span>
              </a>
            <?php } ?>
            <?php if ($montagem[0]['soquete'] == $montagem[1]['soquete']) { ?>
              <p class="small confere mb-1 mt-3"><i class="bi bi-check-square-fill"></i> Processador e placa-mãe no soquete <?= escapar($montagem[0]['soquete']) ?></p>
            <?php } ?>
            <?php if ($montagem[3]['potencia_w'] >= $fonte_minima) { ?>
              <p class="small confere mb-0"><i class="bi bi-check-square-fill"></i> Fonte de <?= $montagem[3]['potencia_w'] ?> W, a montagem pede <?= $fonte_minima ?> W</p>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <div class="col-lg-4 d-flex flex-column gap-3">
    <?php if ($promo) { ?>
      <a href="catalogo.php?categoria=placas-de-video" class="painel banner-secundario bloco-promo p-4 d-flex align-items-center gap-3 text-reset text-decoration-none flex-grow-1">
        <div>
          <p class="rotulo texto-destaque mb-1">Placas de vídeo</p>
          <h2 class="h4">Até <?= $promo['desconto'] ?>% de desconto</h2>
          <p class="small mb-0">a partir de</p>
          <p class="mb-0"><strong class="preco"><?= brl($promo['a_partir']) ?></strong> <span class="small">no Pix</span></p>
        </div>
        <img src="assets/img/produtos/<?= escapar($promo['imagem']) ?>" alt="">
      </a>
    <?php } ?>
    <div class="painel banner-secundario p-4 flex-grow-1">
      <p class="rotulo texto-destaque mb-1">Primeira compra</p>
      <h2 class="h4">5% off com o cupom <span class="text-nowrap">BEMVINDO5</span></h2>
      <p class="small texto-cinza">Vale no cartão. Não soma com o desconto do Pix.</p>
      <button type="button" id="copiar-cupom" class="btn btn-outline-primary btn-sm">Copiar cupom</button>
    </div>
  </div>
</div>

<div class="row g-3 small mb-5">
  <div class="col-6 col-lg-3"><i class="bi bi-qr-code fs-5 texto-destaque"></i> <strong>10% off no Pix</strong><br><span class="texto-cinza">Em todo o site</span></div>
  <div class="col-6 col-lg-3"><i class="bi bi-credit-card fs-5 texto-destaque"></i> <strong>12x sem juros</strong><br><span class="texto-cinza">No cartão de crédito</span></div>
  <div class="col-6 col-lg-3"><i class="bi bi-truck fs-5 texto-destaque"></i> <strong>Frete grátis</strong><br><span class="texto-cinza">Em compras acima de R$ 1.000</span></div>
  <div class="col-6 col-lg-3"><i class="bi bi-shield-check fs-5 texto-destaque"></i> <strong>Garantia de 12 meses</strong><br><span class="texto-cinza">E troca em até 7 dias</span></div>
</div>

<section id="ofertas" class="faixa-ofertas p-3 p-lg-4 mb-5">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h2 class="titulo-secao">Ofertas do dia</h2>
      <p class="small texto-suave mb-0">Os preços voltam ao normal à meia-noite</p>
    </div>
    <div class="small">Termina em <span id="contador" class="contador">00:00:00</span></div>
  </div>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($ofertas as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<section class="mb-5">
  <h2 class="titulo-secao mb-3">Departamentos</h2>
  <div class="row g-2 text-center">
    <?php foreach ($categorias as $categoria) { ?>
      <div class="col-3 col-lg">
        <a href="catalogo.php?categoria=<?= escapar($categoria['slug']) ?>" class="departamento h-100">
          <img src="assets/img/produtos/<?= escapar($categoria['imagem']) ?>" alt="">
          <span class="d-block mt-2"><?= escapar($categoria['nome']) ?></span>
        </a>
      </div>
    <?php } ?>
  </div>
</section>

<div class="row g-4 mb-5">
  <section class="col-lg-7">
    <h2 class="titulo-secao mb-3">Mais vendidos</h2>
    <!-- Ranking: a ordem é a informação, por isso uma lista numerada e não mais cards -->
    <ol class="ranking painel list-unstyled mb-0">
      <?php foreach ($mais_vendidos as $posicao => $produto) { ?>
        <li class="d-flex align-items-center gap-3 p-3 <?= $posicao < 4 ? 'border-bottom' : '' ?>">
          <span class="posicao"><?= $posicao + 1 ?></span>
          <img src="assets/img/produtos/<?= escapar($produto['imagem']) ?>" alt="" class="d-none d-sm-block">
          <div class="flex-grow-1 overflow-hidden">
            <a href="produto.php?id=<?= $produto['id'] ?>" class="nome-produto">
              <?= escapar($produto['nome']) ?></a>
            <span class="small texto-cinza"><?= $produto['vendidos'] ?> vendidos</span>
          </div>
          <div class="text-end text-nowrap">
            <div class="preco fs-5"><?= brl($produto['preco'] * 0.9) ?></div>
            <span class="small texto-cinza">no Pix</span>
          </div>
        </li>
      <?php } ?>
    </ol>
  </section>

  <section class="col-lg-5">
    <h2 class="titulo-secao mb-3">Marcas na Voltra</h2>
    <div class="painel p-4">
      <!-- Só marcas que existem no catálogo; cada uma leva para a busca -->
      <?php $marcas = ['AMD' => 'AMD', 'Intel' => 'Intel', 'MSI' => 'MSI', 'ASUS' => 'ASUS', 'Gigabyte' => 'Gigabyte',
                       'Corsair' => 'Corsair', 'Kingston' => 'Kingston', 'Logitech' => 'Logitech', 'HyperX' => 'HyperX',
                       'LG' => 'UltraGear', 'Samsung' => 'Samsung', 'NZXT' => 'NZXT']; ?>
      <div class="row row-cols-3 g-3 text-center">
        <?php foreach ($marcas as $marca => $termo) { ?>
          <div class="col"><a href="catalogo.php?busca=<?= urlencode($termo) ?>" class="marca-link"><?= $marca ?></a></div>
        <?php } ?>
      </div>
    </div>
  </section>
</div>

<section class="mb-4">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <h2 class="titulo-secao">Novidades na loja</h2>
    <a href="catalogo.php" class="small fw-semibold">Ver todos os produtos</a>
  </div>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($novidades as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<?php include 'views/layout/footer.php'; ?>
