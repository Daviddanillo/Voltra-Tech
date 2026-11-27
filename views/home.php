<?php include 'views/layout/header.php'; ?>

<section class="painel p-3">
  <h1 class="h4 fw-bold mb-3">Mais vendidos</h1>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php foreach ($produtos as $produto) { include 'views/componentes/card_produto.php'; } ?>
  </div>
</section>

<?php include 'views/layout/footer.php'; ?>
