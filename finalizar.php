<?php
require 'includes/conexao.php';
require 'controllers/PedidoController.php';

$controller = new PedidoController($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller->finalizar();
} else {
    $controller->confirmado();
}
