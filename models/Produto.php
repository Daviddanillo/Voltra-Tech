<?php
class Produto extends Base {
    public function listarMaisVendidos($limite) {
        $sql = $this->pdo->prepare('SELECT * FROM produtos ORDER BY vendidos DESC LIMIT ?');
        $sql->bindValue(1, $limite, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function listarOfertas() {
        return $this->pdo->query('SELECT * FROM produtos WHERE em_oferta = 1 ORDER BY vendidos DESC')->fetchAll();
    }

    // Os últimos cadastrados: produto novo no admin aparece aqui sozinho
    public function listarNovidades($limite) {
        $sql = $this->pdo->prepare('SELECT * FROM produtos WHERE estoque > 0 ORDER BY criado_em DESC, id DESC LIMIT ?');
        $sql->bindValue(1, $limite, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Maior desconto no Pix, menor preço e a foto do mais vendido de uma categoria (usado no banner)
    public function resumoCategoria($slug) {
        $sql = $this->pdo->prepare('SELECT MAX(ROUND((1 - p.preco * 0.9 / p.preco_antigo) * 100)) AS desconto,
                                    MIN(p.preco * 0.9) AS a_partir,
                                    (SELECT imagem FROM produtos WHERE categoria_id = c.id ORDER BY vendidos DESC LIMIT 1) AS imagem
                                    FROM produtos p JOIN categorias c ON c.id = p.categoria_id
                                    WHERE c.slug = ? AND p.estoque > 0 GROUP BY c.id');
        $sql->execute([$slug]);
        return $sql->fetch();
    }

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

    // Só entra no SQL o filtro que foi preenchido. Os valores vão separados, pelo "?", o que evita SQL Injection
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

        // Só estas ordens são aceitas; qualquer outro valor vira "mais vendidos"
        $ordens = ['menor' => 'preco ASC', 'maior' => 'preco DESC'];
        $sql .= ' ORDER BY ' . ($ordens[$ordem] ?? 'vendidos DESC');

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute($valores);
        return $consulta->fetchAll();
    }

    public function listarPorCategoria($slug) {
        $sql = $this->pdo->prepare('SELECT p.* FROM produtos p JOIN categorias c ON c.id = p.categoria_id
                                    WHERE c.slug = ? AND p.estoque > 0 ORDER BY p.preco');
        $sql->execute([$slug]);
        return $sql->fetchAll();
    }

    public function contarResumo() {
        return $this->pdo->query('SELECT COUNT(*) AS total, SUM(estoque = 0) AS sem_estoque FROM produtos')->fetch();
    }

    // Os mesmos campos servem para cadastrar e para editar, sempre nesta ordem
    private $campos = 'categoria_id = ?, nome = ?, descricao = ?, preco = ?, preco_antigo = ?,
                       estoque = ?, soquete = ?, consumo_w = ?, potencia_w = ?, imagem = ?';

    public function inserir($dados) {
        $sql = $this->pdo->prepare('INSERT INTO produtos SET ' . $this->campos);
        $sql->execute($dados);
    }

    public function atualizar($id, $dados) {
        $dados[] = $id;
        $sql = $this->pdo->prepare('UPDATE produtos SET ' . $this->campos . ' WHERE id = ?');
        $sql->execute($dados);
    }

    // Produto que já está em algum pedido não pode sumir, senão o histórico quebra
    public function trocarImagem($id, $imagem) {
        $this->pdo->prepare('UPDATE produtos SET imagem = ? WHERE id = ?')->execute([$imagem, $id]);
    }

    public function excluir($id) {
        try {
            $sql = $this->pdo->prepare('DELETE FROM produtos WHERE id = ?');
            $sql->execute([$id]);
            return true;
        } catch (PDOException $erro) {
            return false;
        }
    }
}
