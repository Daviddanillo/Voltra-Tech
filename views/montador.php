<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho" class="small mb-2"><a href="index.php">Início</a> › Voltra Build</nav>
<div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
  <div>
    <h1 class="h2 fw-bold mb-0"><i class="bi bi-lightning-charge-fill text-primary"></i> Voltra Build <span class="fw-normal text-secondary fs-4">· Monte seu PC</span></h1>
    <p class="text-secondary mb-0">Escolha uma peça de cada etapa. A gente confere a compatibilidade para você.</p>
  </div>
  <a href="montador.php">Recomeçar montagem</a>
</div>

<div class="row g-4">
  <section class="col-lg-8">
    <div class="painel p-4">
      <?php $etapa = 1; ?>
      <?php foreach ($pecas as $slug => $nome) { ?>
        <label for="<?= $slug ?>" class="form-label fw-semibold">
          <?= $etapa++ ?>. <?= $nome ?><?= $slug == 'placas-de-video' ? ' <span class="text-secondary fw-normal">(opcional)</span>' : '' ?>
        </label>
        <select id="<?= $slug ?>" class="form-select mb-3 peca" data-nome="<?= $nome ?>" <?= $slug == 'placas-de-video' ? '' : 'required' ?>>
          <option value="">Escolha <?= $slug == 'placas-de-video' ? 'se quiser uma placa de vídeo' : 'a peça' ?></option>
          <?php foreach ($opcoes[$slug] as $produto) { ?>
            <option value="<?= $produto['id'] ?>"
              data-id="<?= $produto['id'] ?>" data-nome="<?= escapar($produto['nome']) ?>" data-preco="<?= $produto['preco'] ?>"
              data-estoque="<?= $produto['estoque'] ?>" data-imagem="<?= escapar($produto['imagem']) ?>"
              data-soquete="<?= escapar($produto['soquete'] ?? '') ?>" data-consumo="<?= $produto['consumo_w'] ?>"
              data-potencia="<?= $produto['potencia_w'] ?>">
              <?= escapar($produto['nome']) ?> · <?= brl($produto['preco'] * 0.9) ?> no Pix
            </option>
          <?php } ?>
        </select>
      <?php } ?>
    </div>
  </section>

  <aside class="col-lg-4">
    <div class="painel p-4">
      <h2 class="h5 fw-bold">Sua montagem</h2>
      <table class="table table-sm small mb-3"><tbody id="lista-montagem"></tbody></table>

      <div class="bg-light rounded p-3 mb-3">
        <div class="d-flex justify-content-between small">
          <span>Consumo estimado</span><strong id="texto-consumo">0 W</strong>
        </div>
        <div class="progress my-2" style="height: 8px">
          <div id="barra-consumo" class="progress-bar"></div>
        </div>
        <div id="avisos-montagem" class="small"></div>
      </div>

      <p class="small text-secondary mb-0">Total no Pix</p>
      <p class="preco fs-2 mb-0" id="total-montagem">R$ 0,00</p>
      <p class="small text-secondary" id="parcelas-montagem"></p>

      <button type="button" id="adicionar-montagem" class="btn btn-primary btn-lg w-100" disabled>Adicionar montagem ao carrinho</button>
      <p id="falta-montagem" class="small texto-laranja text-center mt-2 mb-0"></p>
    </div>
  </aside>
</div>

<?php include 'views/layout/footer.php'; ?>
