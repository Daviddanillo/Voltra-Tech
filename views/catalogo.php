<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho">
  <ol class="breadcrumb small mb-2">
    <li class="breadcrumb-item"><a href="index.php">Início</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= escapar($titulo) ?></li>
  </ol>
</nav>
<h1 class="h2 fw-bold"><?= escapar($titulo) ?>
  <small id="total-produtos" class="fs-6 fw-normal texto-cinza"><?= count($produtos) ?> produtos encontrados</small></h1>

<div class="row g-3 mt-1">
  <?php if (!$favoritos) { ?>
  <aside class="col-lg-3">
    <form id="filtros" action="catalogo.php" method="get" class="painel p-3">
      <div class="d-flex justify-content-between mb-3">
        <h2 class="h5 fw-bold mb-0">Filtrar</h2>
        <a href="catalogo.php" class="small">Limpar filtros</a>
      </div>
      <input type="hidden" name="busca" value="<?= escapar($busca) ?>">

      <h3 class="h6 fw-bold">Departamento</h3>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="categoria" id="cat-todas" value="" <?= $categoria ? '' : 'checked' ?>>
        <label class="form-check-label" for="cat-todas">Todos</label>
      </div>
      <?php foreach ($categorias as $item) { ?>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="categoria" id="cat-<?= $item['id'] ?>"
            value="<?= escapar($item['slug']) ?>" <?= ($categoria && $categoria['id'] == $item['id']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="cat-<?= $item['id'] ?>"><?= escapar($item['nome']) ?></label>
        </div>
      <?php } ?>

      <h3 class="h6 fw-bold mt-3">Preço no Pix</h3>
      <div class="d-flex align-items-center gap-2 mb-3">
        <label for="preco_min" class="visually-hidden">Preço mínimo</label>
        <input type="number" id="preco_min" name="preco_min" class="form-control" placeholder="R$ 0" min="0" value="<?= escapar($_GET['preco_min'] ?? '') ?>">
        até
        <label for="preco_max" class="visually-hidden">Preço máximo</label>
        <input type="number" id="preco_max" name="preco_max" class="form-control" placeholder="R$ 10.000" min="0" value="<?= escapar($_GET['preco_max'] ?? '') ?>">
      </div>
      <button type="submit" class="btn btn-primary w-100">Aplicar filtros</button>
    </form>
  </aside>
  <?php } ?>

  <section class="<?= $favoritos ? 'col-12' : 'col-lg-9' ?>">
    <div class="painel p-2 px-3 mb-3 d-flex justify-content-end align-items-center gap-2 <?= $favoritos ? 'd-none' : '' ?>">
      <label for="ordem" class="small">Ordenar por</label>
      <!-- form="filtros" liga este select ao formulário da lateral -->
      <select id="ordem" name="ordem" form="filtros" class="form-select w-auto">
        <option value="vendidos" <?= $ordem == 'vendidos' ? 'selected' : '' ?>>Mais vendidos</option>
        <option value="menor" <?= $ordem == 'menor' ? 'selected' : '' ?>>Menor preço</option>
        <option value="maior" <?= $ordem == 'maior' ? 'selected' : '' ?>>Maior preço</option>
      </select>
    </div>

    <div id="sem-favoritos" class="painel p-5 text-center d-none">
      <p class="fs-5 mb-2">Você ainda não salvou nenhum produto.</p>
      <p class="texto-cinza">Toque no coração de um produto para guardá-lo aqui.</p>
      <a href="catalogo.php" class="btn btn-primary">Ver produtos</a>
    </div>

    <?php if (count($produtos) == 0) { ?>
      <div class="painel p-5 text-center">
        <p class="fs-5 mb-2">Nenhum produto encontrado.</p>
        <a href="catalogo.php" class="btn btn-primary">Ver todos os produtos</a>
      </div>
    <?php } ?>

    <div <?= $favoritos ? 'id="lista-favoritos"' : '' ?> class="row row-cols-2 row-cols-md-3 <?= $favoritos ? 'row-cols-xl-5' : 'row-cols-xl-4' ?> g-3">
      <?php foreach ($produtos as $produto) { include 'views/componentes/card_produto.php'; } ?>
    </div>
  </section>
</div>

<?php include 'views/layout/footer.php'; ?>
