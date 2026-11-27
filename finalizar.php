<?php
require 'includes/conexao.php';
require 'controllers/PedidoController.php';

$controller = new PedidoController($pdo);
$controller->finalizar();
