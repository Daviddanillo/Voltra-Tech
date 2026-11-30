<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho">
  <ol class="breadcrumb small mb-3">
    <li class="breadcrumb-item"><a href="index.php">Início</a></li>
    <li class="breadcrumb-item"><a href="catalogo.php?categoria=<?= escapar($produto['slug']) ?>"><?= escapar($produto['categoria']) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= escapar($produto['nome']) ?></li>
  </ol>
</nav>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="position-relative">
      <div class="foto-produto p-5">
        <img src="assets/img/produtos/<?= escapar($produto['imagem']) ?>" alt="<?= escapar($produto['nome']) ?>">
      </div>
      <button type="button" class="btn-favorito" data-id="<?= $produto['id'] ?>" aria-pressed="false" aria-label="Favoritar <?= escapar($produto['nome']) ?>">
        <i class="bi bi-heart"></i>
      </button>
    </div>
  </div>

  <div class="col-md-6">
    <?php if ($pix >= 1000) { ?><span class="badge selo-frete">Frete grátis</span><?php } ?>
    <span class="badge text-bg-light"><?= $produto['vendidos'] ?> vendidos</span>
    <h1 class="h2 fw-bold mt-2"><?= escapar($produto['nome']) ?></h1>
    <p class="small texto-cinza">Código: <?= $produto['id'] ?></p>

    <div class="caixa-preco bg-white mb-3">
      <p class="small texto-cinza mb-0">De <s><?= brl($produto['preco_antigo']) ?></s> por</p>
      <p class="mb-0"><span class="preco fs-2"><?= brl($pix) ?></span> à vista no Pix</p>
      <p class="texto-economia mb-1">Você economiza <?= brl($produto['preco'] - $pix) ?> pagando no Pix (10% de desconto)</p>
      <p class="mb-0">ou <strong><?= brl($produto['preco']) ?></strong> em até <strong>12x de <?= brl($produto['preco'] / 12) ?></strong> sem juros no cartão</p>
    </div>

    <?php if ($produto['estoque'] == 0) { ?>
      <p class="text-danger fw-semibold">Produto esgotado</p>
    <?php } elseif ($produto['estoque'] <= 10) { ?>
      <p class="texto-destaque fw-semibold"><i class="bi bi-exclamation-triangle"></i> Restam só <?= $produto['estoque'] ?> unidades em estoque</p>
    <?php } else { ?>
      <p class="texto-economia fw-semibold"><i class="bi bi-check-circle"></i> Em estoque</p>
    <?php } ?>

    <div class="d-flex gap-2 mb-3">
      <label for="quantidade" class="visually-hidden">Quantidade</label>
      <input type="number" id="quantidade" class="form-control w-auto" value="1" min="1" max="<?= $produto['estoque'] ?>">
      <button type="button" id="comprar-produto" class="btn btn-destaque btn-lg flex-grow-1 btn-comprar" <?= $produto['estoque'] == 0 ? 'disabled' : '' ?>
        data-id="<?= $produto['id'] ?>" data-nome="<?= escapar($produto['nome']) ?>" data-preco="<?= $produto['preco'] ?>"
        data-estoque="<?= $produto['estoque'] ?>" data-imagem="<?= escapar($produto['imagem']) ?>">
        <i class="bi bi-cart3"></i> Adicionar ao carrinho
      </button>
    </div>

    <div class="painel p-3 mb-3">
      <label for="regiao-frete" class="fw-bold mb-2"><i class="bi bi-truck"></i> Calcule o frete</label>
      <select id="regiao-frete" class="form-select" data-preco="<?= $produto['preco'] ?>">
        <option value="">Escolha sua região</option>
        <option>Distrito Federal</option>
        <option>Centro-Oeste</option>
        <option>Sudeste e Sul</option>
        <option>Norte e Nordeste</option>
      </select>
      <p id="resultado-frete" class="small mt-2 mb-0">Compras acima de R$ 1.000 têm frete grátis para todo o Brasil.</p>
    </div>

    <p class="small text-secondary">Garantia de 12 meses e troca em até 7 dias. Vendido e entregue pela Voltra Tech.</p>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <section class="painel p-4 h-100">
      <h2 class="h5 fw-bold">Descrição</h2>
      <p><?= escapar($produto['descricao']) ?></p>
      <a href="montador.php">Vai montar um PC? O Voltra Build confere se esta peça é compatível</a>
    </section>
  </div>
  <div class="col-md-6">
    <section class="painel p-4 h-100">
      <h2 class="h5 fw-bold">Especificações técnicas</h2>
      <table class="table mb-0">
        <tr><th>Departamento</th><td><?= escapar($produto['categoria']) ?></td></tr>
        <?php if ($produto['soquete']) { ?><tr><th>Soquete</th><td><?= escapar($produto['soquete']) ?></td></tr><?php } ?>
        <?php if ($produto['consumo_w']) { ?><tr><th>Consumo</th><td><?= $produto['consumo_w'] ?> W</td></tr><?php } ?>
        <?php if ($produto['potencia_w']) { ?><tr><th>Potência</th><td><?= $produto['potencia_w'] ?> W</td></tr><?php } ?>
        <tr><th>Estoque</th><td><?= $produto['estoque'] ?> unidades</td></tr>
        <tr><th>Garantia</th><td>12 meses</td></tr>
      </table>
    </section>
  </div>
</div>

<?php if (count($relacionados) > 0) { ?>
  <section>
    <h2 class="titulo-secao mb-3">Veja também</h2>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
      <?php foreach ($relacionados as $produto) { include 'views/componentes/card_produto.php'; } ?>
    </div>
  </section>
<?php } ?>

<?php include 'views/layout/footer.php'; ?>
