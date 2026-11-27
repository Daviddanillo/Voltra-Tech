<?php
// Model de categorias
class Categoria {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        return $this->pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
    }

    public function buscarPorSlug($slug) {
        $sql = $this->pdo->prepare('SELECT * FROM categorias WHERE slug = ?');
        $sql->execute([$slug]);
        return $sql->fetch();
    }
}
