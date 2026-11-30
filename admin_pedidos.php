<?php
require 'includes/conexao.php';
require 'controllers/AdminPedidoController.php';

$controller = new AdminPedidoController($pdo);

if (($_POST['acao'] ?? '') == 'status') {
    $controller->mudarStatus();
} elseif (isset($_GET['id'])) {
    $controller->detalhe((int) $_GET['id']);
} else {
    $controller->index();
}
