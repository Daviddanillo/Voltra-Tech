<?php include 'views/layout/header.php'; ?>

<h1 class="h2 fw-bold mb-3">Pedido nº <?= $pedido['id'] ?></h1>
<?php $aba_admin = 'pedidos'; include 'views/componentes/menu_admin.php'; ?>

<?php if ($mensagem) { ?><div class="alert alert-success"><?= escapar($mensagem) ?></div><?php } ?>

<div class="row g-3">
  <div class="col-lg-8">
    <?php include 'views/componentes/pedido_resumo.php'; ?>
  </div>

  <div class="col-lg-4">
    <div class="painel p-4 mb-3">
      <h2 class="h5 fw-bold">Cliente</h2>
      <p class="mb-1"><?= escapar($pedido['cliente']) ?></p>
      <p class="mb-1"><?= escapar($pedido['email']) ?></p>
      <p class="mb-1"><?= escapar($pedido['telefone'] ?? '') ?></p>
      <p class="texto-cinza small mb-0">Pedido feito em <?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></p>
    </div>

    <form method="post" action="admin_pedidos.php" class="painel p-4">
      <h2 class="h5 fw-bold">Mudar status</h2>
      <input type="hidden" name="acao" value="status">
      <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select mb-3">
        <?php foreach ($etapas as $etapa) { ?>
          <option value="<?= escapar($etapa) ?>" <?= $pedido['status'] == $etapa ? 'selected' : '' ?>><?= escapar($etapa) ?></option>
        <?php } ?>
      </select>
      <button type="submit" class="btn btn-primary w-100">Salvar status</button>
    </form>
  </div>
</div>

<?php include 'views/layout/footer.php'; ?>
