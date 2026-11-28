<?php
require 'includes/conexao.php';
require 'controllers/AdminController.php';

$controller = new AdminController($pdo);
$acao = $_POST['acao'] ?? '';

if ($acao == 'salvar') {
    $controller->salvar();
} elseif ($acao == 'buscar') {
    $controller->buscar();
} elseif ($acao == 'excluir') {
    $controller->excluir();
} else {
    $controller->index();
}
