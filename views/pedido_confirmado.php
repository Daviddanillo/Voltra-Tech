<?php include 'views/layout/header.php'; ?>

<div class="painel p-5 text-center mx-auto" style="max-width: 600px">
  <i class="bi bi-check-circle-fill texto-economia display-3"></i>
  <h1 class="h2 fw-bold mt-3">Pedido nº <?= $pedido['numero'] ?> confirmado</h1>
  <p class="fs-5 mb-1">Total: <strong><?= brl($pedido['total']) ?></strong></p>
  <p class="text-secondary">
    <?php if ($pedido['pagamento'] == 'pix') { ?>
      Pagamento no Pix, com 10% de desconto.
    <?php } else { ?>
      Cartão de crédito em <?= $pedido['parcelas'] ?>x de <?= brl($pedido['total'] / $pedido['parcelas']) ?> sem juros.
    <?php } ?>
    Entrega para <?= escapar($pedido['regiao']) ?>.
  </p>
  <div class="d-flex flex-wrap justify-content-center gap-2">
    <a href="pedidos.php?id=<?= $pedido['numero'] ?>" class="btn btn-primary">Acompanhar pedido</a>
    <a href="index.php" class="btn btn-outline-primary">Voltar para a loja</a>
  </div>
</div>

<!-- A compra já está salva no banco, então o carrinho do navegador pode ser esvaziado -->
<script>localStorage.removeItem('carrinho');</script>

<?php include 'views/layout/footer.php'; ?>
