<?php
require 'includes/conexao.php';
require 'controllers/MontadorController.php';

$controller = new MontadorController($pdo);
$controller->index();
