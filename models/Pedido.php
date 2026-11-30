<?php
class Pedido extends Base {
    // As 4 etapas do pedido, na ordem. Também serve para validar o que o admin envia.
    public $status = ['Recebido', 'Pago', 'Enviado', 'Entregue'];

    // Mesma tabela do carrinho.js. Aqui ela vale de verdade, porque o navegador pode ser alterado.
    public function calcularFrete($regiao, $subtotal) {
        $fretes = ['Distrito Federal' => 15, 'Centro-Oeste' => 25, 'Sudeste e Sul' => 35, 'Norte e Nordeste' => 45];

        if (!isset($fretes[$regiao])) {
            return null;
        }
        if ($subtotal > 1000) {
            return 0;
        }
        return $fretes[$regiao];
    }

    public function ehPrimeiraCompra($usuario_id) {
        $sql = $this->pdo->prepare('SELECT COUNT(*) FROM pedidos WHERE usuario_id = ?');
        $sql->execute([$usuario_id]);
        return $sql->fetchColumn() == 0;
    }

    // Salva o pedido, os itens e baixa o estoque. Se qualquer parte falhar, nada é salvo.
    public function salvar($usuario_id, $regiao, $frete, $cupom, $pagamento, $parcelas, $total, $itens) {
        $this->pdo->beginTransaction();

        $sql = $this->pdo->prepare('INSERT INTO pedidos (usuario_id, regiao, frete, cupom, forma_pagamento, parcelas, total)
                                    VALUES (?, ?, ?, ?, ?, ?, ?)');
        $sql->execute([$usuario_id, $regiao, $frete, $cupom, $pagamento, $parcelas, $total]);
        $pedido_id = $this->pdo->lastInsertId();

        $inserirItem = $this->pdo->prepare('INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
        $baixarEstoque = $this->pdo->prepare('UPDATE produtos SET estoque = estoque - ?, vendidos = vendidos + ? WHERE id = ?');

        foreach ($itens as $item) {
            $inserirItem->execute([$pedido_id, $item['id'], $item['quantidade'], $item['preco']]);
            $baixarEstoque->execute([$item['quantidade'], $item['quantidade'], $item['id']]);
        }

        $this->pdo->commit();
        return $pedido_id;
    }

    // Todos os pedidos da loja, com o nome do cliente (painel do admin)
    public function listarTodos() {
        $sql = $this->pdo->query('SELECT pedidos.*, usuarios.nome AS cliente FROM pedidos
                                  JOIN usuarios ON usuarios.id = pedidos.usuario_id ORDER BY pedidos.id DESC');
        return $sql->fetchAll();
    }

    public function listarDoUsuario($usuario_id) {
        $sql = $this->pdo->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY id DESC');
        $sql->execute([$usuario_id]);
        return $sql->fetchAll();
    }

    // Um pedido com os dados do cliente e o subtotal (soma dos itens, antes de frete e desconto)
    public function buscar($id) {
        $sql = $this->pdo->prepare('SELECT pedidos.*, usuarios.nome AS cliente, usuarios.email, usuarios.telefone,
                                    (SELECT SUM(quantidade * preco_unitario) FROM pedido_itens WHERE pedido_id = pedidos.id) AS subtotal
                                    FROM pedidos JOIN usuarios ON usuarios.id = pedidos.usuario_id WHERE pedidos.id = ?');
        $sql->execute([$id]);
        return $sql->fetch();
    }

    public function listarItens($pedido_id) {
        $sql = $this->pdo->prepare('SELECT pedido_itens.*, produtos.nome, produtos.imagem FROM pedido_itens
                                    JOIN produtos ON produtos.id = pedido_itens.produto_id WHERE pedido_id = ?');
        $sql->execute([$pedido_id]);
        return $sql->fetchAll();
    }

    public function mudarStatus($id, $status) {
        $sql = $this->pdo->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
        $sql->execute([$status, $id]);
    }
}
