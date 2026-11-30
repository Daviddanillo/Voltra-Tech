<?php
// Usado no detalhe do pedido (cliente e admin): recebe $pedido, $itens e $etapas
$desconto = $pedido['subtotal'] + $pedido['frete'] - $pedido['total'];
$etapa_atual = array_search($pedido['status'], $etapas);
?>
<div class="painel p-3 mb-3">
  <h2 class="h5 fw-bold">Andamento</h2>
  <ol class="list-unstyled row row-cols-2 row-cols-md-4 g-2 mb-0">
    <?php foreach ($etapas as $i => $etapa) { ?>
      <!-- Etapa atual em azul cheio; as já feitas em texto azul; as próximas em cinza -->
      <li class="col">
        <div class="p-2 border text-center <?= $i == $etapa_atual ? 'bg-destaque text-white fw-bold' : ($i < $etapa_atual ? 'texto-destaque' : 'texto-cinza') ?>"
          <?= $i == $etapa_atual ? 'aria-current="step"' : '' ?>>
          <?= escapar($etapa) ?>
        </div>
      </li>
    <?php } ?>
  </ol>
</div>

<div class="painel p-3">
  <h2 class="h5 fw-bold">Itens</h2>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr><th>Produto</th><th class="text-end">Qtd.</th><th class="text-end d-none d-sm-table-cell">Preço</th><th class="text-end">Total</th></tr>
      </thead>
      <tbody>
        <?php foreach ($itens as $item) { ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="assets/img/produtos/<?= escapar($item['imagem']) ?>" alt="" class="img-carrinho">
                <a href="produto.php?id=<?= $item['produto_id'] ?>"><?= escapar($item['nome']) ?></a>
              </div>
            </td>
            <td class="text-end"><?= $item['quantidade'] ?></td>
            <td class="text-end text-nowrap d-none d-sm-table-cell"><?= brl($item['preco_unitario']) ?></td>
            <td class="text-end text-nowrap"><?= brl($item['preco_unitario'] * $item['quantidade']) ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <dl class="row mb-0">
    <dt class="col-6 fw-normal">Subtotal</dt><dd class="col-6 text-end"><?= brl($pedido['subtotal']) ?></dd>
    <dt class="col-6 fw-normal">Frete para <?= escapar($pedido['regiao']) ?></dt>
    <dd class="col-6 text-end"><?= $pedido['frete'] > 0 ? brl($pedido['frete']) : 'Grátis' ?></dd>
    <?php if ($desconto > 0) { ?>
      <dt class="col-6 fw-normal">Desconto <?= $pedido['forma_pagamento'] == 'pix' ? 'do Pix (10%)' : 'do cupom ' . escapar($pedido['cupom']) ?></dt>
      <dd class="col-6 text-end texto-economia">-<?= brl($desconto) ?></dd>
    <?php } ?>
    <dt class="col-6 fw-normal">Pagamento</dt>
    <dd class="col-6 text-end">
      <?php if ($pedido['forma_pagamento'] == 'pix') { ?>
        Pix
      <?php } else { ?>
        Cartão em <?= $pedido['parcelas'] ?>x de <?= brl($pedido['total'] / $pedido['parcelas']) ?>
      <?php } ?>
    </dd>
    <dt class="col-6 border-top pt-2">Total</dt><dd class="col-6 text-end border-top pt-2 preco mb-0"><?= brl($pedido['total']) ?></dd>
  </dl>
</div>
