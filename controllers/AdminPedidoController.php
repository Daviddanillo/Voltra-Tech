<?php
require_once 'models/Pedido.php';

class AdminPedidoController extends Base {
    // Barra quem não é admin antes de qualquer ação
    public function __construct($pdo) {
        exigir_admin();
        parent::__construct($pdo);
    }

    public function index() {
        $pedidos = (new Pedido($this->pdo))->listarTodos();
        $titulo = 'Pedidos da loja';
        require 'views/admin_pedidos.php';
    }

    public function detalhe($id) {
        $pedidoModel = new Pedido($this->pdo);
        $pedido = $pedidoModel->buscar($id);

        if (!$pedido) {
            header('Location: admin_pedidos.php');
            exit;
        }

        $itens = $pedidoModel->listarItens($id);
        $etapas = $pedidoModel->status;
        $mensagem = $_SESSION['admin_mensagem'] ?? '';
        unset($_SESSION['admin_mensagem']);

        $titulo = 'Pedido nº ' . $pedido['id'];
        require 'views/admin_pedido.php';
    }

    // Só aceita um dos 4 status da lista: qualquer outro valor vindo do navegador é ignorado
    public function mudarStatus() {
        $pedidoModel = new Pedido($this->pdo);
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (in_array($status, $pedidoModel->status, true) && $pedidoModel->buscar($id)) {
            $pedidoModel->mudarStatus($id, $status);
            $_SESSION['admin_mensagem'] = 'Status do pedido alterado para ' . $status . '.';
        }

        header('Location: admin_pedidos.php?id=' . $id);
        exit;
    }
}
