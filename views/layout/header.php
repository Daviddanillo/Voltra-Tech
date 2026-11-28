<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> | Voltra Tech</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Figtree:wght@400;500;600;700;800&display=swap">
  <!-- O ?v= muda sempre que o CSS é editado, então o navegador não usa uma versão antiga guardada -->
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>">
  <link rel="icon" href="assets/img/logo.svg?v=<?= filemtime('assets/img/logo.svg') ?>" type="image/svg+xml">
</head>
<body>
<div class="faixa-topo small py-1 d-none d-md-block">
  <div class="container-voltra d-flex justify-content-between">
    <span><strong class="text-white">Frete grátis</strong> para todo o Brasil em compras acima de R$ 1.000</span>
    <span>Loja física em Brasília (DF) · Garantia de 12 meses</span>
  </div>
</div>

<!-- No computador o cabeçalho acompanha a rolagem; no celular não, para não tomar a tela -->
<header class="sticky-lg-top">
  <div class="barra-marca py-2">
    <div class="container-voltra d-flex flex-wrap align-items-center gap-2 gap-lg-4">
      <a href="index.php" class="logo d-flex align-items-center gap-2 me-auto me-lg-0">
        <img src="assets/img/logo.svg?v=<?= filemtime('assets/img/logo.svg') ?>" alt="" width="36" height="36"> Voltra Tech
      </a>
      <form action="catalogo.php" method="get" class="busca d-flex order-last order-lg-0" role="search">
        <label for="busca" class="visually-hidden">Buscar produtos</label>
        <input type="search" id="busca" name="busca" class="form-control" placeholder="Busque por produto, marca ou modelo" value="<?= escapar($_GET['busca'] ?? '') ?>">
        <button class="btn btn-destaque" type="submit" aria-label="Buscar"><i class="bi bi-search"></i></button>
      </form>
      <div class="d-flex align-items-center gap-3">
        <?php if (isset($_SESSION['usuario_id'])) { ?>
          <div class="dropdown">
            <button type="button" class="atalho border-0 bg-transparent dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i><span class="d-none d-lg-inline text-start">Olá,<br><strong><?= escapar($_SESSION['usuario_nome']) ?></strong></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($_SESSION['usuario_tipo'] == 'admin') { ?>
                <li><a class="dropdown-item" href="admin.php">Painel de produtos</a></li>
              <?php } ?>
              <li><a class="dropdown-item" href="sair.php">Sair</a></li>
            </ul>
          </div>
        <?php } else { ?>
          <a href="conta.php" class="atalho"><i class="bi bi-person"></i><span class="d-none d-lg-inline">Entre ou<br><strong>cadastre-se</strong></span></a>
        <?php } ?>
        <a href="catalogo.php?favoritos=1" class="atalho" aria-label="Meus favoritos">
          <span class="position-relative"><i class="bi bi-heart"></i>
            <span id="favoritos-qtd" class="badge rounded-pill bg-destaque position-absolute top-0 start-100 translate-middle">0</span></span>
        </a>
        <a href="carrinho.php" class="atalho" aria-label="Carrinho">
          <span id="icone-carrinho" class="position-relative"><i class="bi bi-cart3"></i>
            <span id="carrinho-qtd" class="badge rounded-pill bg-destaque position-absolute top-0 start-100 translate-middle">0</span></span>
          <span class="d-none d-lg-inline ms-2">Carrinho<br><strong id="carrinho-total">R$ 0,00</strong></span>
        </a>
      </div>
    </div>
  </div>

  <nav class="menu bg-white border-bottom small">
    <div class="container-voltra d-flex align-items-center gap-4">
      <!-- A lista fica fora da parte que rola, senão ela seria cortada -->
      <div class="dropdown">
        <a href="catalogo.php" class="dropdown-toggle d-block py-2" data-bs-toggle="dropdown"><i class="bi bi-grid"></i> Departamentos</a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="catalogo.php">Todos os produtos</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=placas-de-video">Placas de vídeo</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=processadores">Processadores</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=placas-mae">Placas-mãe</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=memorias">Memórias</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=armazenamento">Armazenamento</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=fontes">Fontes</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=gabinetes">Gabinetes</a></li>
          <li><a class="dropdown-item" href="catalogo.php?categoria=perifericos">Periféricos</a></li>
        </ul>
      </div>
      <div class="d-flex gap-4 py-2 overflow-auto text-nowrap">
        <a href="index.php#ofertas" class="link-oferta">Ofertas do dia</a>
        <a href="montador.php">Voltra Build</a>
        <a href="catalogo.php?categoria=placas-de-video">Placas de vídeo</a>
        <a href="catalogo.php?categoria=processadores">Processadores</a>
        <a href="catalogo.php?categoria=placas-mae">Placas-mãe</a>
        <a href="catalogo.php?categoria=memorias">Memórias</a>
        <a href="catalogo.php?categoria=perifericos">Periféricos</a>
      </div>
    </div>
  </nav>
</header>
<main class="container-voltra py-4">
