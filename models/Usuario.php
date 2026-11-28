<?php
class Usuario extends Base {
    public function buscarPorEmail($email) {
        $sql = $this->pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
        $sql->execute([$email]);
        return $sql->fetch();
    }

    public function cadastrar($nome, $email, $telefone, $senha) {
        $sql = $this->pdo->prepare('INSERT INTO usuarios (nome, email, telefone, senha_hash) VALUES (?, ?, ?, ?)');
        $sql->execute([$nome, $email, $telefone, password_hash($senha, PASSWORD_DEFAULT)]);
        return $this->pdo->lastInsertId();
    }
}
