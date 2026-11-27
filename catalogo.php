<?php
// Catálogo: cria o controller e chama a ação
require 'includes/conexao.php';
require 'controllers/CatalogoController.php';

$controller = new CatalogoController($pdo);
$controller->index();
