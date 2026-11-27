<?php
require_once 'models/Produto.php';

class CarrinhoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Os itens vêm do localStorage pelo JavaScript; o PHP só monta a página
    public function index() {
        $titulo = 'Meu carrinho';
        $logado = isset($_SESSION['usuario_id']);

        // Erro deixado pelo finalizar.php, mostrado uma vez só
        $erro = $_SESSION['erro_carrinho'] ?? '';
        unset($_SESSION['erro_carrinho']);

        $produtoModel = new Produto($this->pdo);
        $sugestoes = $produtoModel->listarMaisVendidos(4);

        require 'views/carrinho.php';
    }
}
