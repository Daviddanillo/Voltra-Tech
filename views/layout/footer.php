</main>
<footer class="rodape mt-5 pt-5 pb-3">
  <div class="container-voltra">
    <div class="row g-4">
      <div class="col-md-4">
        <h2 class="h5 fw-bold text-white">Voltra Tech</h2>
        <p class="small">Hardware, periféricos e montagem de PCs. Loja física em Brasília (DF) e entrega para todo o Brasil.</p>
      </div>
      <div class="col-6 col-md-2">
        <h3 class="h6 text-white">Ajuda</h3>
        <p class="small mb-1">Meus pedidos</p>
        <p class="small mb-1">Trocas e devoluções</p>
        <p class="small mb-1">Fale conosco</p>
      </div>
      <div class="col-6 col-md-3">
        <h3 class="h6 text-white">Institucional</h3>
        <p class="small mb-1">Sobre a Voltra</p>
        <p class="small mb-1">Garantia de 12 meses</p>
        <p class="small mb-1">Troca em até 7 dias</p>
      </div>
      <div class="col-md-3">
        <h3 class="h6 text-white">Formas de pagamento</h3>
        <p class="small mb-1">Pix com 10% de desconto</p>
        <p class="small mb-1">Cartão de crédito em até 12x sem juros</p>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="small mb-0">Voltra Tech · Brasília (DF) · Projeto acadêmico do CEUB</p>
  </div>
</footer>

<a href="https://wa.me/5561999999999" class="btn-whatsapp position-fixed bottom-0 end-0 m-3 rounded-circle d-flex align-items-center justify-content-center fs-2 text-white" target="_blank" aria-label="Falar no WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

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
