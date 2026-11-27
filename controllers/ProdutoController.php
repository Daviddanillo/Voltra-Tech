<?php
require_once 'models/Produto.php';

class ProdutoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function mostrar($id) {
        $produtoModel = new Produto($this->pdo);
        $produto = $produtoModel->buscar($id);

        // Se o produto não existe, volta para o catálogo
        if (!$produto) {
            header('Location: catalogo.php');
            exit;
        }

        $titulo = $produto['nome'];
        $pix = $produto['preco'] * 0.9;
        $relacionados = $produtoModel->listarRelacionados($produto['categoria_id'], $produto['id']);

        require 'views/produto.php';
    }
}
