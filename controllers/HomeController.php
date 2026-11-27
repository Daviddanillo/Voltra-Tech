<?php
require_once 'models/Produto.php';
require_once 'models/Categoria.php';

// Controller da página inicial (RF03, RF04)
class HomeController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $produtoModel = new Produto($this->pdo);
        $categoriaModel = new Categoria($this->pdo);

        $titulo = 'Hardware, periféricos e PC gamer';
        $ofertas = $produtoModel->listarOfertas();
        $categorias = $categoriaModel->listar();
        $mais_vendidos = $produtoModel->listarMaisVendidos(5);

        require 'views/home.php';
    }
}
