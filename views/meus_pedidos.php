<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho">
  <ol class="breadcrumb small mb-2">
    <li class="breadcrumb-item"><a href="index.php">Início</a></li>
    <li class="breadcrumb-item active" aria-current="page">Meus pedidos</li>
  </ol>
</nav>
<h1 class="h2 fw-bold mb-4">Meus pedidos</h1>

<?php if (!$pedidos) { ?>
  <div class="painel p-4">
    <p class="mb-3">Você ainda não fez nenhum pedido.</p>
    <a href="catalogo.php" class="btn btn-primary">Ver produtos</a>
  </div>
<?php } else { ?>
  <div class="painel p-3">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Pedido</th><th>Data</th><th>Status</th><th class="text-end">Total</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($pedidos as $pedido) { ?>
            <tr>
              <td>nº <?= $pedido['id'] ?></td>
              <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></td>
              <td><?= escapar($pedido['status']) ?></td>
              <td class="text-end text-nowrap"><?= brl($pedido['total']) ?></td>
              <td class="text-end"><a href="pedidos.php?id=<?= $pedido['id'] ?>" class="btn btn-sm btn-outline-primary">Ver detalhes</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
<?php } ?>

<?php include 'views/layout/footer.php'; ?>
