<?php
require_once 'models/Produto.php';
require_once 'models/Categoria.php';

// Controller do catálogo: lê os filtros da URL e pede ao model (RF05–RF07)
class CatalogoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $produtoModel = new Produto($this->pdo);
        $categoriaModel = new Categoria($this->pdo);

        // Filtros vindos da URL (formulário com method="get")
        $categoria = null;
        if (!empty($_GET['categoria'])) {
            $categoria = $categoriaModel->buscarPorSlug($_GET['categoria']);
        }
        $busca = trim($_GET['busca'] ?? '');
        $preco_min = empty($_GET['preco_min']) ? 0 : (float) $_GET['preco_min'];
        $preco_max = empty($_GET['preco_max']) ? 999999 : (float) $_GET['preco_max'];
        $ordem = $_GET['ordem'] ?? 'vendidos';

        $categoria_id = $categoria ? $categoria['id'] : null;
        $produtos = $produtoModel->filtrar($categoria_id, $busca, $preco_min, $preco_max, $ordem);
        $categorias = $categoriaModel->listar();

        if ($categoria) {
            $titulo = $categoria['nome'];
        } elseif ($busca != '') {
            $titulo = 'Resultados para "' . $busca . '"';
        } else {
            $titulo = 'Todos os produtos';
        }

        require 'views/catalogo.php';
    }
}
