<?php
// Model de produtos: todas as consultas SQL da tabela produtos ficam nesta classe
class Produto {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarMaisVendidos($limite) {
        $sql = $this->pdo->prepare('SELECT * FROM produtos ORDER BY vendidos DESC LIMIT ?');
        $sql->bindValue(1, $limite, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function listarOfertas() {
        return $this->pdo->query('SELECT * FROM produtos WHERE em_oferta = 1 ORDER BY vendidos DESC')->fetchAll();
    }

    // Produto com o nome e o slug da categoria (para o caminho "Início > Categoria > Produto")
    public function buscar($id) {
        $sql = $this->pdo->prepare('SELECT p.*, c.nome AS categoria, c.slug
                                    FROM produtos p JOIN categorias c ON c.id = p.categoria_id
                                    WHERE p.id = ?');
        $sql->execute([$id]);
        return $sql->fetch();
    }

    public function listarRelacionados($categoria_id, $id) {
        $sql = $this->pdo->prepare('SELECT * FROM produtos WHERE categoria_id = ? AND id <> ? ORDER BY vendidos DESC LIMIT 4');
        $sql->execute([$categoria_id, $id]);
        return $sql->fetchAll();
    }

    // Catálogo: monta o WHERE só com os filtros preenchidos; os valores vão sempre por "?"
    public function filtrar($categoria_id, $busca, $preco_min, $preco_max, $ordem) {
        $sql = 'SELECT * FROM produtos WHERE preco * 0.9 BETWEEN ? AND ?';
        $valores = [$preco_min, $preco_max];

        if ($categoria_id) {
            $sql .= ' AND categoria_id = ?';
            $valores[] = $categoria_id;
        }
        if ($busca != '') {
            $sql .= ' AND nome LIKE ?';
            $valores[] = '%' . $busca . '%';
        }

        if ($ordem == 'menor') {
            $sql .= ' ORDER BY preco ASC';
        } elseif ($ordem == 'maior') {
            $sql .= ' ORDER BY preco DESC';
        } else {
            $sql .= ' ORDER BY vendidos DESC';
        }

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute($valores);
        return $consulta->fetchAll();
    }
}
