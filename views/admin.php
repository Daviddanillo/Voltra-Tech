<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h2 fw-bold mb-0">Produtos</h1>
    <p class="text-secondary mb-0">Olá, <?= escapar($_SESSION['usuario_nome']) ?>. Gerencie o catálogo da loja.</p>
  </div>
  <a href="admin.php#formulario" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo produto</a>
</div>

<?php if ($mensagem) { ?><div class="alert alert-success"><?= escapar($mensagem) ?></div><?php } ?>
<?php if ($erro) { ?><div class="alert alert-danger"><?= escapar($erro) ?></div><?php } ?>

<div class="row g-3 mb-3">
  <div class="col-4"><div class="painel p-3">Produtos cadastrados<br><strong class="fs-3"><?= $resumo['total'] ?></strong></div></div>
  <div class="col-4"><div class="painel p-3">Sem estoque<br><strong class="fs-3"><?= $resumo['sem_estoque'] ?></strong></div></div>
  <div class="col-4"><div class="painel p-3">Categorias<br><strong class="fs-3"><?= count($categorias) ?></strong></div></div>
</div>

<div class="row g-3">
  <section class="col-xl-8">
    <div class="painel p-3">
      <form method="get" action="admin.php" class="d-flex flex-wrap gap-2 mb-3">
        <label for="busca-admin" class="visually-hidden">Buscar produto</label>
        <input type="search" id="busca-admin" name="busca" class="form-control flex-grow-1 w-auto" placeholder="Buscar produto pelo nome" value="<?= escapar($busca) ?>">
        <label for="filtro-categoria" class="visually-hidden">Categoria</label>
        <select id="filtro-categoria" name="categoria" class="form-select w-auto">
          <option value="0">Todas as categorias</option>
          <?php foreach ($categorias as $item) { ?>
            <option value="<?= $item['id'] ?>" <?= $categoria_id == $item['id'] ? 'selected' : '' ?>><?= escapar($item['nome']) ?></option>
          <?php } ?>
        </select>
        <button type="submit" class="btn btn-outline-primary">Buscar</button>
      </form>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr><th>Imagem</th><th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th>Ações</th></tr>
          </thead>
          <tbody>
            <?php foreach ($produtos as $produto) { ?>
              <tr>
                <td><img src="assets/img/produtos/<?= escapar($produto['imagem']) ?>" alt="<?= escapar($produto['nome']) ?>" class="img-carrinho"></td>
                <td><?= escapar($produto['nome']) ?></td>
                <td><?= escapar($nomes_categoria[$produto['categoria_id']]) ?></td>
                <td class="text-nowrap"><?= brl($produto['preco']) ?></td>
                <td><?= $produto['estoque'] ?></td>
                <td>
                  <?php if ($produto['estoque'] > 0) { ?>
                    <span class="badge selo-frete">Ativo</span>
                  <?php } else { ?>
                    <span class="badge text-bg-danger">Sem estoque</span>
                  <?php } ?>
                </td>
                <td class="text-nowrap">
                  <a href="admin.php?editar=<?= $produto['id'] ?>#formulario" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                  <form method="post" action="admin.php" class="d-inline form-excluir" data-nome="<?= escapar($produto['nome']) ?>">
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <p class="small text-secondary mb-0">Mostrando <?= count($produtos) ?> de <?= $resumo['total'] ?> produtos</p>
    </div>
  </section>

  <aside class="col-xl-4">
    <form id="formulario" method="post" action="admin.php#formulario" enctype="multipart/form-data" class="painel p-3">
      <div class="d-flex justify-content-between">
        <h2 class="h5 fw-bold"><?= !empty($editando['id']) ? 'Editar produto' : 'Novo produto' ?></h2>
        <?php if (!empty($editando['id'])) { ?><a href="admin.php" aria-label="Cancelar edição"><i class="bi bi-x-lg"></i></a><?php } ?>
      </div>
      <input type="hidden" name="id" value="<?= $editando['id'] ?? 0 ?>">
      <input type="hidden" name="imagem_atual" value="<?= escapar($editando['imagem'] ?? '') ?>">

      <?php if (!empty($editando['imagem'])) { ?>
        <img src="assets/img/produtos/<?= escapar($editando['imagem']) ?>" alt="Imagem atual" class="img-carrinho mb-2">
      <?php } ?>
      <label for="imagem" class="form-label"><?= !empty($editando['imagem']) ? 'Trocar imagem' : 'Imagem' ?></label>
      <input type="file" id="imagem" name="imagem" class="form-control mb-2" accept=".jpg,.jpeg,.png,.webp">

      <label for="nome-produto" class="form-label">Nome do produto</label>
      <div class="input-group mb-2">
        <input type="text" id="nome-produto" name="nome" class="form-control" value="<?= escapar($editando['nome'] ?? '') ?>" required>
        <button type="submit" name="acao" value="buscar" class="btn btn-outline-primary" formnovalidate><i class="bi bi-search"></i> SerpApi</button>
      </div>
      <p class="small text-secondary">O botão busca fotos e preços de mercado pelo nome.</p>

      <?php if ($fotos) { ?>
        <p class="form-label mb-1">Escolha uma foto</p>
        <div class="row g-2 mb-2">
          <?php foreach ($fotos as $i => $foto) { ?>
            <label class="col-4 foto-serp">
              <input type="radio" name="foto_serp" value="<?= $i ?>" class="visually-hidden">
              <img src="<?= escapar($foto['thumbnail']) ?>" alt="Foto <?= $i + 1 ?>, de <?= escapar($foto['source']) ?>" class="w-100 rounded border">
            </label>
          <?php } ?>
        </div>
      <?php } ?>
      <?php if ($precos) { ?>
        <p class="form-label mb-1">Menores preços no mercado</p>
        <ul class="small mb-3">
          <?php foreach ($precos as $oferta) { ?>
            <li><strong><?= brl($oferta['extracted_price']) ?></strong> na <?= escapar($oferta['source']) ?></li>
          <?php } ?>
        </ul>
      <?php } ?>

      <label for="categoria_id" class="form-label">Categoria</label>
      <select id="categoria_id" name="categoria_id" class="form-select mb-2">
        <?php foreach ($categorias as $item) { ?>
          <option value="<?= $item['id'] ?>" <?= ($editando['categoria_id'] ?? 0) == $item['id'] ? 'selected' : '' ?>><?= escapar($item['nome']) ?></option>
        <?php } ?>
      </select>

      <div class="row g-2 mb-2">
        <div class="col-6">
          <label for="preco" class="form-label">Preço (cartão)</label>
          <input type="number" step="0.01" id="preco" name="preco" class="form-control" value="<?= $editando['preco'] ?? '' ?>" required>
        </div>
        <div class="col-6">
          <label for="preco_antigo" class="form-label">Preço antigo</label>
          <input type="number" step="0.01" id="preco_antigo" name="preco_antigo" class="form-control" value="<?= $editando['preco_antigo'] ?? '' ?>" required>
        </div>
        <div class="col-6">
          <label for="estoque" class="form-label">Estoque</label>
          <input type="number" id="estoque" name="estoque" class="form-control" min="0" value="<?= $editando['estoque'] ?? 0 ?>">
        </div>
        <div class="col-6">
          <label for="consumo_w" class="form-label">Consumo (W)</label>
          <input type="number" id="consumo_w" name="consumo_w" class="form-control" value="<?= $editando['consumo_w'] ?? '' ?>">
        </div>
        <div class="col-6">
          <label for="soquete" class="form-label">Soquete</label>
          <input type="text" id="soquete" name="soquete" class="form-control" placeholder="Só CPU e placa" value="<?= escapar($editando['soquete'] ?? '') ?>">
        </div>
        <div class="col-6">
          <label for="potencia_w" class="form-label">Potência (W)</label>
          <input type="number" id="potencia_w" name="potencia_w" class="form-control" placeholder="Só fontes" value="<?= $editando['potencia_w'] ?? '' ?>">
        </div>
      </div>

      <label for="descricao" class="form-label">Descrição</label>
      <textarea id="descricao" name="descricao" class="form-control mb-3" rows="3"><?= escapar($editando['descricao'] ?? '') ?></textarea>

      <button type="submit" name="acao" value="salvar" class="btn btn-primary w-100"><?= !empty($editando['id']) ? 'Salvar alterações' : 'Cadastrar produto' ?></button>
    </form>
  </aside>
</div>

<?php include 'views/layout/footer.php'; ?>
