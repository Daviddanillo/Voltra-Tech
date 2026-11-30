<?php
require 'includes/conexao.php';
require 'controllers/PedidoController.php';

$controller = new PedidoController($pdo);

if (isset($_GET['id'])) {
    $controller->detalhe((int) $_GET['id']);
} else {
    $controller->meusPedidos();
}
