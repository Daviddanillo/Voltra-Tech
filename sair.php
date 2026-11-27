<?php
require 'includes/conexao.php';
require 'controllers/ContaController.php';

$controller = new ContaController($pdo);
$controller->sair();
