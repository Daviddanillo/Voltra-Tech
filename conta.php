<?php
require 'includes/conexao.php';
require 'controllers/ContaController.php';

$controller = new ContaController($pdo);
$acao = $_POST['acao'] ?? '';

if ($acao == 'entrar') {
    $controller->entrar();
} elseif ($acao == 'cadastrar') {
    $controller->cadastrar();
} else {
    $controller->index();
}
