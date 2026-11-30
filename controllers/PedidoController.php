<?php
require_once 'models/Produto.php';
require_once 'models/Pedido.php';

class PedidoController extends Base {
    // Refaz todas as contas com os preços do banco: o total que veio do navegador não é usado
    public function finalizar() {
        exigir_login();

        $recebidos = json_decode($_POST['itens'] ?? '', true);
        $pagamento = $_POST['pagamento'] ?? '';
        $parcelas = (int) ($_POST['parcelas'] ?? 1);
        $cupom = $_POST['cupom'] ?? '';
        $usuario_id = $_SESSION['usuario_id'];

        if (!is_array($recebidos) || count($recebidos) == 0) {
            $this->voltarComErro('Seu carrinho está vazio.');
        }
        if ($pagamento != 'pix' && $pagamento != 'cartao') {
            $this->voltarComErro('Escolha a forma de pagamento.');
        }

        $produtoModel = new Produto($this->pdo);
        $pedidoModel = new Pedido($this->pdo);
        $itens = [];
        $subtotal = 0;

        foreach ($recebidos as $recebido) {
            $produto = $produtoModel->buscar((int) $recebido['id']);
            $quantidade = (int) $recebido['quantidade'];

            if (!$produto || $quantidade < 1) {
                $this->voltarComErro('Um dos produtos do carrinho não existe mais.');
            }
            if ($quantidade > $produto['estoque']) {
                $this->voltarComErro('Temos só ' . $produto['estoque'] . ' unidades de ' . $produto['nome'] . '.');
            }

            $itens[] = ['id' => $produto['id'], 'quantidade' => $quantidade, 'preco' => $produto['preco']];
            $subtotal += $produto['preco'] * $quantidade;
        }

        $frete = $pedidoModel->calcularFrete($_POST['regiao'] ?? '', $subtotal);
        if ($frete === null) {
            $this->voltarComErro('Escolha uma região de entrega válida.');
        }

        // Pix: 10% e sem cupom. Cartão: cupom de 5% só na primeira compra.
        $desconto = 0;
        if ($pagamento == 'pix') {
            $desconto = $subtotal * 0.1;
            $cupom = '';
            $parcelas = 1;
        } elseif ($cupom != '') {
            if ($cupom != 'BEMVINDO5' || !$pedidoModel->ehPrimeiraCompra($usuario_id)) {
                $this->voltarComErro('O cupom BEMVINDO5 vale só na primeira compra.');
            }
            $desconto = $subtotal * 0.05;
        }
        if ($parcelas < 1 || $parcelas > 12) {
            $parcelas = 1;
        }

        $total = round($subtotal - $desconto + $frete, 2);
        $numero = $pedidoModel->salvar($usuario_id, $_POST['regiao'], $frete, $cupom ?: null, $pagamento, $parcelas, $total, $itens);

        // Redireciona depois de salvar: assim o F5 não envia a compra de novo
        $_SESSION['pedido'] = ['numero' => $numero, 'total' => $total, 'pagamento' => $pagamento,
                               'parcelas' => $parcelas, 'regiao' => $_POST['regiao']];
        header('Location: finalizar.php');
    }

    public function confirmado() {
        if (!isset($_SESSION['pedido'])) {
            header('Location: index.php');
            exit;
        }
        $pedido = $_SESSION['pedido'];
        $titulo = 'Pedido confirmado';
        require 'views/pedido_confirmado.php';
    }

    public function meusPedidos() {
        exigir_login();
        $pedidos = (new Pedido($this->pdo))->listarDoUsuario($_SESSION['usuario_id']);
        $titulo = 'Meus pedidos';
        require 'views/meus_pedidos.php';
    }

    public function detalhe($id) {
        exigir_login();
        $pedidoModel = new Pedido($this->pdo);
        $pedido = $pedidoModel->buscar($id);

        // o servidor confere o dono: trocar o número na URL não mostra pedido de outra pessoa
        if (!$pedido || $pedido['usuario_id'] != $_SESSION['usuario_id']) {
            header('Location: pedidos.php');
            exit;
        }

        $itens = $pedidoModel->listarItens($id);
        $etapas = $pedidoModel->status;
        $titulo = 'Pedido nº ' . $pedido['id'];
        require 'views/pedido_detalhe.php';
    }

    private function voltarComErro($mensagem) {
        $_SESSION['erro_carrinho'] = $mensagem;
        header('Location: carrinho.php');
        exit;
    }
}
