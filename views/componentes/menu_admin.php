<?php // Abas do painel: recebe $aba_admin ('produtos' ou 'pedidos') para marcar a atual ?>
<nav class="nav nav-tabs mb-4" aria-label="Painel do administrador">
  <a href="admin.php" class="nav-link <?= $aba_admin == 'produtos' ? 'active' : '' ?>" <?= $aba_admin == 'produtos' ? 'aria-current="page"' : '' ?>>Produtos</a>
  <a href="admin_pedidos.php" class="nav-link <?= $aba_admin == 'pedidos' ? 'active' : '' ?>" <?= $aba_admin == 'pedidos' ? 'aria-current="page"' : '' ?>>Pedidos</a>
</nav>
