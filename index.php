<?php
// Controller da página inicial: busca os dados no model e entrega para a view
require 'includes/conexao.php';
require 'models/produto.php';

$titulo = 'Página inicial';
$produtos = listar_mais_vendidos($pdo, 10);

require 'views/home.php';
