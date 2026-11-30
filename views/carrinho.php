<?php include 'views/layout/header.php'; ?>

<?php if ($erro) { ?><div class="alert alert-danger"><?= escapar($erro) ?></div><?php } ?>

<div id="carrinho-vazio" class="painel p-5 text-center d-none">
  <p class="fs-4 fw-bold">Seu carrinho está vazio</p>
  <a href="catalogo.php" class="btn btn-primary">Ver produtos</a>
</div>

<form id="carrinho-cheio" action="finalizar.php" method="post" class="row g-4">
  <input type="hidden" name="itens" id="campo-itens">
  <input type="hidden" name="cupom" id="campo-cupom">

  <div class="col-lg-8">
    <div class="alert alert-success">
      <i class="bi bi-truck"></i> <strong id="texto-frete"></strong>
      <div class="progress mt-2" style="height: 6px">
        <div id="barra-frete" class="progress-bar bg-success"></div>
      </div>
    </div>

    <section class="painel p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h1 class="h4 fw-bold mb-0">Meu carrinho</h1>
        <a href="catalogo.php">Continuar comprando</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr><th class="d-none d-sm-table-cell"></th><th>Produto</th><th style="width: 80px">Qtd.</th><th class="text-end">Total</th></tr>
          </thead>
          <tbody id="itens-carrinho"></tbody>
        </table>
      </div>
    </section>

    <section class="painel p-3 row g-3 mx-0">
      <div class="col-md-6">
        <label for="cupom" class="form-label fw-semibold">Cupom de desconto</label>
        <div class="d-flex gap-2">
          <input type="text" id="cupom" class="form-control" placeholder="Digite o código">
          <button type="button" id="aplicar-cupom" class="btn btn-outline-primary">Aplicar</button>
        </div>
        <p id="mensagem-cupom" class="small mt-1 mb-0">Cupons valem no cartão e não somam com o desconto do Pix.</p>
      </div>
      <div class="col-md-6">
        <label for="regiao" class="form-label fw-semibold">Região de entrega</label>
        <select id="regiao" name="regiao" class="form-select">
          <option>Distrito Federal</option>
          <option>Centro-Oeste</option>
          <option>Sudeste e Sul</option>
          <option>Norte e Nordeste</option>
        </select>
        <p class="small mt-1 mb-0">Frete de R$ 15,00 a R$ 45,00, grátis acima de R$ 1.000.</p>
      </div>
    </section>
  </div>

  <aside class="col-lg-4">
    <div class="painel p-4">
      <h2 class="h4 fw-bold">Resumo do pedido</h2>
      <!-- Campos calculados pelo JavaScript; o servidor refaz a conta -->
      <div class="row g-0 align-items-center">
        <label for="resumo-subtotal" class="col-5">Subtotal</label>
        <div class="col-7"><input type="text" readonly tabindex="-1" class="form-control-plaintext text-end" id="resumo-subtotal"></div>
        <label for="resumo-frete" class="col-5">Frete</label>
        <div class="col-7"><input type="text" readonly tabindex="-1" class="form-control-plaintext text-end texto-economia" id="resumo-frete"></div>
        <label for="resumo-desconto" class="col-5">Desconto</label>
        <div class="col-7"><input type="text" readonly tabindex="-1" class="form-control-plaintext text-end texto-economia" id="resumo-desconto"></div>
      </div>
      <div class="row g-0 align-items-center border-top">
        <label for="resumo-total" class="col-5 fs-5 fw-bold">Total</label>
        <div class="col-7"><input type="text" readonly tabindex="-1" class="form-control-plaintext text-end preco" id="resumo-total"></div>
      </div>

      <p class="fw-semibold mt-3 mb-2">Como você quer pagar?</p>
      <div class="form-check border-top py-2 ps-4">
        <input class="form-check-input" type="radio" name="pagamento" id="pix" value="pix" checked>
        <label class="form-check-label" for="pix"><strong>Pix</strong> <span class="badge selo-frete">10% off</span></label>
      </div>
      <div class="form-check border-top border-bottom py-2 ps-4 mb-3">
        <input class="form-check-input" type="radio" name="pagamento" id="cartao" value="cartao">
        <label class="form-check-label" for="cartao"><strong>Cartão de crédito</strong> em até 12x sem juros</label>
      </div>
      <div id="bloco-parcelas" class="mb-3 d-none">
        <label for="parcelas" class="form-label">Parcelas</label>
        <select id="parcelas" name="parcelas" class="form-select"></select>
      </div>

      <?php if ($logado) { ?>
        <button type="submit" class="btn btn-destaque btn-lg w-100">Finalizar compra</button>
      <?php } else { ?>
        <a href="conta.php?voltar=carrinho" class="btn btn-destaque btn-lg w-100">Entrar para finalizar</a>
        <p class="small text-secondary text-center mt-2 mb-0">Seu carrinho continua salvo.</p>
      <?php } ?>
    </div>
  </aside>
</form>

<section class="mt-5">
  <h2 class="h4 fw-bold mb-3">Aproveite e leve também</h2>
  <div class="row row-cols-2 row-cols-lg-4 g-3">
    <?php foreach ($sugestoes as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<?php include 'views/layout/footer.php'; ?>
