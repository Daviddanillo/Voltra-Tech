<?php
// Página do produto: cria o controller e chama a ação
require 'includes/conexao.php';
require 'controllers/ProdutoController.php';

$controller = new ProdutoController($pdo);
$controller->mostrar((int) ($_GET['id'] ?? 0));
