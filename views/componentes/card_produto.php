<?php
// Usado dentro de um foreach: recebe o $produto da vez
$pix = $produto['preco'] * 0.9;
$desconto = round((1 - $pix / $produto['preco_antigo']) * 100);
$link = 'produto.php?id=' . $produto['id'];
$esgotado = $produto['estoque'] == 0;

// O que importa para montar um PC: soquete e watts (só aparece quando o produto tem)
$specs = [];
if ($produto['soquete']) {
    $specs[] = $produto['soquete'];
}
if ($produto['potencia_w']) {
    $specs[] = $produto['potencia_w'] . ' W';
} elseif ($produto['consumo_w'] > 10) {
    $specs[] = 'consome ' . $produto['consumo_w'] . ' W';
}
?>
<div class="col">
  <article class="card-produto h-100 d-flex flex-column <?= $esgotado ? 'esgotado' : '' ?>">
    <div class="position-relative">
      <a href="<?= $link ?>" class="foto-produto">
        <img src="assets/img/produtos/<?= escapar($produto['imagem']) ?>" alt="<?= escapar($produto['nome']) ?>">
      </a>
      <button type="button" class="btn-favorito" data-id="<?= $produto['id'] ?>" aria-pressed="false" aria-label="Favoritar <?= escapar($produto['nome']) ?>">
        <i class="bi bi-heart"></i>
      </button>
    </div>
    <div class="p-3 d-flex flex-column flex-grow-1">
      <?php if ($specs) { ?>
        <div class="d-flex flex-wrap gap-1 mb-2">
          <?php foreach ($specs as $spec) { ?><span class="spec"><?= escapar($spec) ?></span><?php } ?>
        </div>
      <?php } ?>
      <a href="<?= $link ?>" class="nome-produto mb-3"><?= escapar($produto['nome']) ?></a>

      <div class="mt-auto">
        <div class="small texto-cinza"><s><?= brl($produto['preco_antigo']) ?></s> <span class="texto-desconto">-<?= $desconto ?>%</span></div>
        <div class="preco"><?= brl($pix) ?></div>
        <div class="small texto-cinza">no Pix ou 12x de <?= brl($produto['preco'] / 12) ?></div>
        <!-- Uma informação só, a mais importante: falta de estoque, estoque baixo ou frete grátis -->
        <div class="small fw-semibold linha-info my-2">
          <?php if ($esgotado) { ?>
            <span class="texto-cinza">Sem estoque no momento</span>
          <?php } elseif ($produto['em_oferta'] && $produto['estoque'] <= 20) { ?>
            <span class="texto-destaque">Restam só <?= $produto['estoque'] ?> unidades</span>
            <!-- A barra mostra quanto ainda resta, numa escala de 20 unidades -->
            <div class="barra-estoque"><div style="width: <?= $produto['estoque'] * 5 ?>%"></div></div>
          <?php } elseif ($pix >= 1000) { ?>
            <span class="texto-economia"><i class="bi bi-truck"></i> Frete grátis</span>
          <?php } ?>
        </div>
        <button type="button" class="btn btn-destaque w-100 btn-comprar" <?= $esgotado ? 'disabled' : '' ?>
          data-id="<?= $produto['id'] ?>" data-nome="<?= escapar($produto['nome']) ?>" data-preco="<?= $produto['preco'] ?>"
          data-estoque="<?= $produto['estoque'] ?>" data-imagem="<?= escapar($produto['imagem']) ?>">
          <?= $esgotado ? 'Indisponível' : '<i class="bi bi-cart3"></i> Comprar' ?>
        </button>
      </div>
    </div>
  </article>
</div>
