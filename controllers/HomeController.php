<?php
require_once 'models/Produto.php';
require_once 'models/Categoria.php';

class HomeController extends Base {
    public function index() {
        $produtoModel = new Produto($this->pdo);
        $categoriaModel = new Categoria($this->pdo);

        $titulo = 'Hardware, periféricos e PC gamer';
        $ofertas = $produtoModel->listarOfertas();
        $categorias = $categoriaModel->listarComFoto();
        $mais_vendidos = $produtoModel->listarMaisVendidos(5);
        $novidades = $produtoModel->listarNovidades(5);
        $promo = $produtoModel->resumoCategoria('placas-de-video');

        // Montagem de exemplo do banner: processador, placa-mãe, placa de vídeo e fonte reais do banco,
        // conferidas com a mesma regra do Voltra Build (fonte com 20% de folga sobre o consumo)
        $montagem = [];
        $consumo = 0;
        foreach ([8, 14, 1, 31] as $id) {
            $peca = $produtoModel->buscar($id);
            if ($peca) {
                $montagem[] = $peca;
                $consumo += (int) $peca['consumo_w'];
            }
        }
        $fonte_minima = ceil($consumo * 1.2);

        require 'views/home.php';
    }
}
