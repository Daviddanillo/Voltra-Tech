<?php include 'views/layout/header.php'; ?>

<div id="banner" class="carousel slide banner mb-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="banner-conteudo d-flex align-items-center gap-4">
        <div class="flex-grow-1">
          <span class="badge bg-laranja mb-3">Semana Voltra · só até domingo</span>
          <h1 class="display-5 fw-bold">Placas de vídeo com até 33% de desconto</h1>
          <p class="fs-5">a partir de <strong class="fs-3">R$ 989,10</strong> no Pix</p>
          <a href="catalogo.php?categoria=placas-de-video" class="btn btn-light btn-lg">Ver placas de vídeo</a>
        </div>
        <img src="assets/img/produtos/produto-1.jpg" alt="Placa de vídeo MSI GeForce RTX 4060" class="banner-foto d-none d-md-block">
      </div>
    </div>
    <div class="carousel-item">
      <div class="banner-conteudo d-flex align-items-center gap-4">
        <div class="flex-grow-1">
          <span class="badge bg-laranja mb-3"><i class="bi bi-lightning-fill"></i> Voltra Build</span>
          <h2 class="display-5 fw-bold">Monte seu PC peça por peça</h2>
          <p class="fs-5">A gente confere se as peças são compatíveis para você.</p>
          <a href="montador.php" class="btn btn-light btn-lg">Abrir o Voltra Build</a>
        </div>
        <img src="assets/img/produtos/produto-37.jpg" alt="Gabinete Rise Mode Galaxy Glass com fans iluminados" class="banner-foto d-none d-md-block">
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#banner" data-bs-slide="prev" aria-label="Anterior">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#banner" data-bs-slide="next" aria-label="Próximo">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<div class="painel row g-0 text-center text-md-start small mb-4">
  <div class="col-6 col-md-3 p-3"><i class="bi bi-qr-code fs-4 text-primary"></i> <strong>10% off no Pix</strong><br>Desconto em todo o site</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-credit-card fs-4 text-primary"></i> <strong>12x sem juros</strong><br>No cartão de crédito</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-truck fs-4 text-primary"></i> <strong>Frete grátis</strong><br>Acima de R$ 1.000</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-shield-check fs-4 text-primary"></i> <strong>Compra segura</strong><br>Site protegido e garantia</div>
</div>

<section id="ofertas" class="painel p-3 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-lightning-fill texto-laranja"></i> Ofertas do dia
      <small class="fs-6 fw-normal text-secondary">Preços que acabam à meia-noite</small></h2>
    <div>Termina em <span id="contador" class="contador">00:00:00</span></div>
  </div>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($ofertas as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<section class="mb-4">
  <h2 class="h4 fw-bold mb-3">Navegue por departamento</h2>
  <div class="row g-2">
    <?php foreach ($categorias as $categoria) { ?>
      <div class="col-3 col-lg">
        <a href="catalogo.php?categoria=<?= escapar($categoria['slug']) ?>" class="painel departamento d-block text-center p-3 h-100">
          <img src="assets/img/produtos/<?= escapar($categoria['imagem']) ?>" alt="" class="img-departamento">
          <span class="d-block small mt-2"><?= escapar($categoria['nome']) ?></span>
        </a>
      </div>
    <?php } ?>
  </div>
</section>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="banner h-100 p-4">
      <p class="mb-1"><span class="badge bg-laranja"><i class="bi bi-lightning-fill"></i> Voltra Build</span></p>
      <h2 class="h4 fw-bold">Monte seu PC do seu jeito</h2>
      <p>Escolha peça por peça. A gente avisa se alguma não for compatível.</p>
      <a href="montador.php" class="btn btn-light">Abrir o Voltra Build</a>
    </div>
  </div>
  <div class="col-md-6">
    <div class="painel cupom h-100 p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <p class="texto-laranja fw-semibold mb-1">Primeira compra</p>
        <h2 class="h4 fw-bold">5% de desconto com o cupom BEMVINDO5</h2>
        <p class="small text-secondary mb-0">Válido no cartão. Não acumula com o desconto do Pix.</p>
      </div>
      <button type="button" id="copiar-cupom" class="btn btn-dark">Copiar cupom</button>
    </div>
  </div>
</div>

<section class="painel p-3 mb-4">
  <h2 class="h4 fw-bold mb-3">Mais vendidos</h2>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($mais_vendidos as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<div class="painel row g-0 small">
  <div class="col-6 col-md-3 p-3"><i class="bi bi-shield-check text-primary"></i> <strong>Garantia de 12 meses</strong><br>Em todos os produtos novos</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-arrow-repeat text-primary"></i> <strong>Troca em até 7 dias</strong><br>Sem complicação</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-shop text-primary"></i> <strong>Loja física em Brasília</strong><br>Retire ou tire dúvidas</div>
  <div class="col-6 col-md-3 p-3"><i class="bi bi-chat-dots text-primary"></i> <strong>Atendimento humano</strong><br>Pelo WhatsApp e e-mail</div>
</div>

<?php include 'views/layout/footer.php'; ?>
