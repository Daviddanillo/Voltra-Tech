<?php
class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function buscarPorEmail($email) {
        $sql = $this->pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
        $sql->execute([$email]);
        return $sql->fetch();
    }

    // A senha nunca é salva como foi digitada, só o hash dela
    public function cadastrar($nome, $email, $telefone, $senha) {
        $sql = $this->pdo->prepare('INSERT INTO usuarios (nome, email, telefone, senha_hash) VALUES (?, ?, ?, ?)');
        $sql->execute([$nome, $email, $telefone, password_hash($senha, PASSWORD_DEFAULT)]);
        return $this->pdo->lastInsertId();
    }
}
