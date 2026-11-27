<?php
// Card de produto: incluído dentro de um foreach, recebe a variável $produto
$pix = $produto['preco'] * 0.9;
$desconto = round((1 - $pix / $produto['preco_antigo']) * 100);
$link = 'produto.php?id=' . $produto['id'];
?>
<div class="col">
  <div class="card card-produto h-100">
    <div class="card-body d-flex flex-column">
      <div class="d-flex justify-content-between mb-2">
        <span class="badge selo-desconto">-<?= $desconto ?>%</span>
        <i class="bi bi-heart text-secondary" aria-hidden="true"></i>
      </div>
      <a href="<?= $link ?>" class="text-center mb-3">
        <img src="assets/img/produtos/<?= escapar($produto['imagem']) ?>" alt="<?= escapar($produto['nome']) ?>" class="img-produto">
      </a>
      <a href="<?= $link ?>" class="nome-produto"><?= escapar($produto['nome']) ?></a>
      <div class="estrelas small my-1" aria-label="5 estrelas">
        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
      </div>
      <s class="small text-secondary"><?= brl($produto['preco_antigo']) ?></s>
      <div class="preco"><?= brl($pix) ?></div>
      <div class="small">à vista no Pix · <span class="texto-economia">economize <?= brl($produto['preco'] - $pix) ?></span></div>
      <div class="small text-secondary mb-2">ou <?= brl($produto['preco']) ?> em 12x de <?= brl($produto['preco'] / 12) ?></div>
      <?php if ($produto['em_oferta'] && $produto['estoque'] <= 20) { ?>
        <div class="small texto-laranja fw-semibold mb-2">Restam só <?= $produto['estoque'] ?> unidades</div>
      <?php } ?>
      <div class="mb-3">
        <?php if ($pix >= 1000) { ?>
          <span class="badge selo-frete">Frete grátis</span>
        <?php } else { ?>
          <span class="badge text-bg-light">+<?= $produto['vendidos'] ?> vendidos</span>
        <?php } ?>
      </div>
      <button type="button" class="btn btn-primary mt-auto btn-comprar"
        data-id="<?= $produto['id'] ?>" data-nome="<?= escapar($produto['nome']) ?>" data-preco="<?= $produto['preco'] ?>"
        data-estoque="<?= $produto['estoque'] ?>" data-imagem="<?= escapar($produto['imagem']) ?>">
        <i class="bi bi-cart"></i> Comprar
      </button>
    </div>
  </div>
</div>
