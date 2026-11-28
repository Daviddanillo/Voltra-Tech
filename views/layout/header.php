<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> | Voltra Tech</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap">
  <!-- O ?v= muda sempre que o CSS é editado, então o navegador não usa uma versão antiga guardada -->
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>">
  <link rel="icon" href="assets/img/logo.svg?v=<?= filemtime('assets/img/logo.svg') ?>" type="image/svg+xml">
</head>
<body>
<header>
  <div class="faixa-topo small py-1">
    <div class="container-voltra d-flex justify-content-between">
      <span><strong>Frete grátis</strong> para todo o Brasil em compras acima de R$ 1.000</span>
      <span class="d-none d-md-inline">Loja física em Brasília · Atendimento</span>
    </div>
  </div>

  <div class="barra-azul py-2">
    <div class="container-voltra d-flex flex-wrap align-items-center gap-3">
      <a href="index.php" class="text-white text-decoration-none fw-bold fs-4 d-flex align-items-center gap-2">
        <img src="assets/img/logo.svg?v=<?= filemtime('assets/img/logo.svg') ?>" alt="" width="38" height="38"> Voltra Tech
      </a>
      <form action="catalogo.php" method="get" class="busca d-flex flex-grow-1 order-last order-lg-0" role="search">
        <label for="busca" class="visually-hidden">Buscar produtos</label>
        <input type="search" id="busca" name="busca" class="form-control" placeholder="Busque por placa de vídeo, processador, SSD..." value="<?= escapar($_GET['busca'] ?? '') ?>">
        <button class="btn btn-laranja" type="submit" aria-label="Buscar"><i class="bi bi-search"></i></button>
      </form>
      <div class="d-flex align-items-center gap-3 ms-auto small">
        <?php if (isset($_SESSION['usuario_id'])) { ?>
          <span><i class="bi bi-person"></i> Olá, <?= escapar($_SESSION['usuario_nome']) ?></span>
          <?php if ($_SESSION['usuario_tipo'] == 'admin') { ?>
            <a href="admin.php" class="text-white">Painel</a>
          <?php } ?>
          <a href="sair.php" class="text-white">Sair</a>
        <?php } else { ?>
          <a href="conta.php" class="text-white text-decoration-none"><i class="bi bi-person"></i> Entrar ou cadastre-se</a>
        <?php } ?>
        <i class="bi bi-heart fs-5" aria-hidden="true"></i>
        <a href="carrinho.php" class="text-white text-decoration-none d-flex align-items-center gap-2">
          <span class="position-relative fs-5">
            <i class="bi bi-cart"></i>
            <span id="carrinho-qtd" class="badge rounded-pill bg-laranja position-absolute top-0 start-100 translate-middle">0</span>
          </span>
          <span>Carrinho<br><strong id="carrinho-total">R$ 0,00</strong></span>
        </a>
      </div>
    </div>
  </div>

  <nav class="menu bg-white border-bottom small">
    <div class="container-voltra d-flex gap-4 py-2 overflow-auto text-nowrap">
      <a href="catalogo.php"><i class="bi bi-list"></i> Departamentos</a>
      <a href="index.php#ofertas" class="link-oferta"><i class="bi bi-lightning-fill"></i> Ofertas do dia</a>
      <a href="montador.php"><i class="bi bi-lightning-charge-fill text-primary"></i> Voltra Build: monte seu PC</a>
      <a href="catalogo.php?categoria=placas-de-video">Placas de vídeo</a>
      <a href="catalogo.php?categoria=processadores">Processadores</a>
      <a href="catalogo.php?categoria=placas-mae">Placas-mãe</a>
      <a href="catalogo.php?categoria=memorias">Memórias</a>
      <a href="catalogo.php?categoria=armazenamento">Armazenamento</a>
      <a href="catalogo.php?categoria=perifericos">Periféricos</a>
    </div>
  </nav>
</header>
<main class="container-voltra py-4">
