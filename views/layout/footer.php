</main>
<footer class="rodape mt-5 pt-5 pb-3">
  <div class="container-voltra">
    <div class="row g-4">
      <div class="col-md-4">
        <h2 class="h5 fw-bold text-white">Voltra Tech</h2>
        <p class="small">Hardware, periféricos e montagem de PCs. Loja física em Brasília (DF) e entrega para todo o Brasil.</p>
      </div>
      <div class="col-6 col-md-2">
        <h3 class="h6 text-white">Navegue</h3>
        <ul class="list-unstyled small mb-0">
          <li class="mb-1"><a href="catalogo.php">Todos os produtos</a></li>
          <li class="mb-1"><a href="montador.php">Voltra Build</a></li>
          <li class="mb-1"><a href="pedidos.php">Meus pedidos</a></li>
          <?php if (!isset($_SESSION['usuario_id'])) { ?><li class="mb-1"><a href="conta.php">Entrar</a></li><?php } ?>
        </ul>
      </div>
      <!-- Políticas da loja: só texto, porque não têm página própria -->
      <div class="col-6 col-md-3">
        <h3 class="h6 text-white">Garantia e trocas</h3>
        <p class="small mb-1">Garantia de 12 meses em todos os produtos.</p>
        <p class="small mb-1">Troca em até 7 dias após a entrega.</p>
      </div>
      <div class="col-md-3">
        <h3 class="h6 text-white">Formas de pagamento</h3>
        <p class="small mb-1">Pix com 10% de desconto.</p>
        <p class="small mb-1">Cartão de crédito em até 12x sem juros.</p>
      </div>
    </div>
    <hr class="border-secondary">
    <div class="d-flex flex-wrap justify-content-between gap-2 small">
      <p class="mb-0">Voltra Tech, Brasília (DF). Projeto acadêmico do CEUB.</p>
      <a href="apresentacao.php">Apresentação do projeto</a>
    </div>
  </div>
</footer>

<div class="toast-container position-fixed bottom-0 start-0 p-3">
  <div id="aviso" class="toast text-bg-dark" role="status">
    <div class="toast-body" id="aviso-texto"></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- O ?v= com a data do arquivo faz o navegador baixar o JS de novo sempre que ele muda -->
<script src="assets/js/main.js?v=<?= filemtime('assets/js/main.js') ?>"></script>
<script src="assets/js/carrinho.js?v=<?= filemtime('assets/js/carrinho.js') ?>"></script>
<?php if (isset($script_pagina)) { ?><script src="assets/js/<?= $script_pagina ?>?v=<?= filemtime('assets/js/' . $script_pagina) ?>"></script><?php } ?>
</body>
</html>
