<?php
require_once 'models/Produto.php';
require_once 'models/Categoria.php';

class CatalogoController extends Base {
    public function index() {
        $produtoModel = new Produto($this->pdo);
        $categoriaModel = new Categoria($this->pdo);

        $categoria = $categoriaModel->buscarPorSlug($_GET['categoria'] ?? '');
        $busca = trim($_GET['busca'] ?? '');
        $preco_min = empty($_GET['preco_min']) ? 0 : (float) $_GET['preco_min'];
        $preco_max = empty($_GET['preco_max']) ? 999999 : (float) $_GET['preco_max'];
        $ordem = $_GET['ordem'] ?? 'vendidos';
        // Favoritos ficam no navegador: aqui vem o catálogo inteiro e o main.js mostra só os salvos
        $favoritos = isset($_GET['favoritos']);

        $categoria_id = $categoria ? $categoria['id'] : null;
        $produtos = $produtoModel->filtrar($categoria_id, $busca, $preco_min, $preco_max, $ordem);
        $categorias = $categoriaModel->listar();

        if ($favoritos) {
            $titulo = 'Meus favoritos';
        } elseif ($categoria) {
            $titulo = $categoria['nome'];
        } elseif ($busca != '') {
            $titulo = 'Resultados para "' . $busca . '"';
        } else {
            $titulo = 'Todos os produtos';
        }

        require 'views/catalogo.php';
    }
}
