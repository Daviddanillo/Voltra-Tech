<?php include 'views/layout/header.php'; ?>

<h1 class="h2 fw-bold mb-3">Pedidos da loja</h1>
<?php $aba_admin = 'pedidos'; include 'views/componentes/menu_admin.php'; ?>

<div class="painel p-3">
  <?php if (!$pedidos) { ?>
    <p class="mb-0">Nenhum pedido feito ainda.</p>
  <?php } else { ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Pedido</th><th>Data</th><th>Cliente</th><th>Pagamento</th><th>Status</th><th class="text-end">Total</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($pedidos as $pedido) { ?>
            <tr>
              <td>nº <?= $pedido['id'] ?></td>
              <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></td>
              <td><?= escapar($pedido['cliente']) ?></td>
              <td><?= $pedido['forma_pagamento'] == 'pix' ? 'Pix' : 'Cartão' ?></td>
              <td><?= escapar($pedido['status']) ?></td>
              <td class="text-end text-nowrap"><?= brl($pedido['total']) ?></td>
              <td class="text-end"><a href="admin_pedidos.php?id=<?= $pedido['id'] ?>" class="btn btn-sm btn-outline-primary">Abrir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include 'views/layout/footer.php'; ?>
