<?php
// Model de produtos: todas as consultas SQL da tabela produtos ficam aqui

function listar_mais_vendidos($pdo, $limite) {
    $sql = $pdo->prepare('SELECT * FROM produtos ORDER BY vendidos DESC LIMIT ?');
    $sql->bindValue(1, $limite, PDO::PARAM_INT);
    $sql->execute();
    return $sql->fetchAll();
}
