<?php
require 'includes/conexao.php';
require 'controllers/ApresentacaoController.php';

$controller = new ApresentacaoController($pdo);
$controller->index($_GET['aba'] ?? 'componentes');
