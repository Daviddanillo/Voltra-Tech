<?php
require 'includes/conexao.php';
require 'controllers/CatalogoController.php';

$controller = new CatalogoController($pdo);
$controller->index();
