<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho">
  <ol class="breadcrumb small mb-2">
    <li class="breadcrumb-item"><a href="index.php">Início</a></li>
    <li class="breadcrumb-item"><a href="pedidos.php">Meus pedidos</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pedido nº <?= $pedido['id'] ?></li>
  </ol>
</nav>
<h1 class="h2 fw-bold mb-1">Pedido nº <?= $pedido['id'] ?></h1>
<p class="texto-cinza mb-4">Feito em <?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?>. Status: <strong><?= escapar($pedido['status']) ?></strong>.</p>

<?php include 'views/componentes/pedido_resumo.php'; ?>

<?php include 'views/layout/footer.php'; ?>
