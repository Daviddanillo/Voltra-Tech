<?php
class Categoria extends Base {
    public function listar() {
        return $this->pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
    }

    // Cada categoria vem com a foto do seu produto mais vendido, usada nos departamentos da página inicial
    public function listarComFoto() {
        return $this->pdo->query('SELECT c.*, (SELECT p.imagem FROM produtos p WHERE p.categoria_id = c.id
                                  ORDER BY p.vendidos DESC LIMIT 1) AS imagem
                                  FROM categorias c ORDER BY c.id')->fetchAll();
    }

    public function buscarPorSlug($slug) {
        $sql = $this->pdo->prepare('SELECT * FROM categorias WHERE slug = ?');
        $sql->execute([$slug]);
        return $sql->fetch();
    }
}
