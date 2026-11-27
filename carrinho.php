<?php
require 'includes/conexao.php';
require 'controllers/CarrinhoController.php';

$controller = new CarrinhoController($pdo);
$controller->index();
