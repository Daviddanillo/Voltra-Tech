<?php
class Pedido {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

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
}
