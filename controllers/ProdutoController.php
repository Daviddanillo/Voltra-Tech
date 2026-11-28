<?php
require_once 'models/Produto.php';

class ProdutoController extends Base {
    public function mostrar($id) {
        $produtoModel = new Produto($this->pdo);
        $produto = $produtoModel->buscar($id);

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
