<?php
// Página inicial: cria o controller e chama a ação
require 'includes/conexao.php';
require 'controllers/HomeController.php';

$controller = new HomeController($pdo);
$controller->index();
