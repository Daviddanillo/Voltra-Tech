<p>Wireframes gerados a partir das páginas prontas pelo script <code>tools/wireframes.js</code>: o esqueleto de cada página, como um wireframe de baixa fidelidade: textos viram barras, fotos viram caixas com X, sem cor.</p>

<?php if (!$paginas) { ?>
  <!-- Sem o paginas.json ainda não há imagens: mostra como gerar -->
  <div class="alert alert-info">
    Os wireframes ainda não foram gerados. Com o site rodando em <code>http://localhost:8000</code>, rode:
    <pre class="mb-0 mt-2"><code>cd tools && npm install && node wireframes.js</code></pre>
  </div>
<?php } else { ?>
  <?php foreach ($paginas as $pagina) { ?>
    <?php $wireframe = 'assets/img/wireframes/' . $pagina['slug'] . '-wireframe.png'; ?>
    <?php $real = 'assets/img/wireframes/' . $pagina['slug'] . '-real.jpg'; ?>
    <section class="mb-5">
      <h2 class="h5 fw-bold"><?= escapar($pagina['titulo']) ?></h2>
      <p class="small texto-cinza"><a href="<?= escapar($pagina['url']) ?>"><?= escapar($pagina['url']) ?></a></p>
      <div class="row g-3">
        <div class="col-md-6">
          <a href="<?= escapar($wireframe) ?>" class="d-block painel p-2">
            <img src="<?= escapar($wireframe) ?>" alt="Wireframe: <?= escapar($pagina['titulo']) ?>" loading="lazy" class="img-fluid">
          </a>
          <p class="small texto-cinza mt-1 mb-0">Wireframe</p>
        </div>
        <div class="col-md-6">
          <a href="<?= escapar($real) ?>" class="d-block painel p-2">
            <img src="<?= escapar($real) ?>" alt="Página real: <?= escapar($pagina['titulo']) ?>" loading="lazy" class="img-fluid">
          </a>
          <p class="small texto-cinza mt-1 mb-0">Página real</p>
        </div>
      </div>
    </section>
  <?php } ?>
<?php } ?>
