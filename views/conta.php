<?php include 'views/layout/header.php'; ?>

<nav aria-label="Caminho" class="small mb-2"><a href="index.php">Início</a> › Entrar ou cadastrar</nav>
<h1 class="h2 fw-bold mb-4">Entre ou crie sua conta</h1>

<?php if ($voltar == 'carrinho') { ?>
  <div class="alert alert-info">Entre ou crie sua conta para finalizar a compra. Seu carrinho continua salvo.</div>
<?php } ?>

<div class="row g-4">
  <div class="col-lg-5">
    <form method="post" action="conta.php" class="painel p-4">
      <h2 class="h4 fw-bold">Já sou cliente</h2>
      <p class="text-secondary">Entre para finalizar suas compras.</p>
      <?php if ($erro_login) { ?><div class="alert alert-danger"><?= escapar($erro_login) ?></div><?php } ?>

      <input type="hidden" name="acao" value="entrar">
      <input type="hidden" name="voltar" value="<?= escapar($voltar) ?>">
      <label for="login-email" class="form-label">E-mail</label>
      <input type="email" id="login-email" name="email" class="form-control mb-3" required>
      <label for="login-senha" class="form-label">Senha</label>
      <input type="password" id="login-senha" name="senha" class="form-control mb-4" required>
      <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
  </div>

  <div class="col-lg-7">
    <form method="post" action="conta.php" id="form-cadastro" class="painel p-4">
      <h2 class="h4 fw-bold">Criar minha conta</h2>
      <p class="text-secondary">Leva menos de 1 minuto e você ganha 5% na primeira compra.</p>
      <?php if ($erro_cadastro) { ?><div class="alert alert-danger"><?= escapar($erro_cadastro) ?></div><?php } ?>
      <div id="erro-cadastro" class="alert alert-danger d-none"></div>

      <input type="hidden" name="acao" value="cadastrar">
      <input type="hidden" name="voltar" value="<?= escapar($voltar) ?>">
      <label for="nome" class="form-label">Nome completo</label>
      <input type="text" id="nome" name="nome" class="form-control mb-3" value="<?= escapar($_POST['nome'] ?? '') ?>" required>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="email" class="form-label">E-mail</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= escapar($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label for="telefone" class="form-label">Telefone</label>
          <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="(61) 90000-0000" value="<?= escapar($_POST['telefone'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label for="senha" class="form-label">Senha</label>
          <input type="password" id="senha" name="senha" class="form-control" placeholder="Mínimo de 8 caracteres" required>
        </div>
        <div class="col-md-6">
          <label for="confirmacao" class="form-label">Confirmar senha</label>
          <input type="password" id="confirmacao" name="confirmacao" class="form-control" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100">Criar conta</button>
    </form>
  </div>
</div>

<?php include 'views/layout/footer.php'; ?>
