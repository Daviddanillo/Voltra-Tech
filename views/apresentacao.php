<?php include 'views/layout/header.php'; ?>

<h1 class="h2 fw-bold">Apresentação do projeto</h1>
<p class="texto-cinza">Os componentes do site, os wireframes de cada página e a documentação da Voltra Tech.</p>

<!-- Cada aba é um link: o servidor monta só a aba pedida -->
<ul class="nav nav-tabs mb-4">
  <?php foreach (['componentes' => 'Componentes', 'wireframes' => 'Wireframes', 'docs' => 'Docs'] as $chave => $nome) { ?>
    <li class="nav-item">
      <a class="nav-link <?= $aba == $chave ? 'active' : '' ?>" href="apresentacao.php?aba=<?= $chave ?>"
         <?= $aba == $chave ? 'aria-current="page"' : '' ?>><?= $nome ?></a>
    </li>
  <?php } ?>
</ul>

<?php include 'views/apresentacao/' . $aba . '.php'; ?>

<?php include 'views/layout/footer.php'; ?>
