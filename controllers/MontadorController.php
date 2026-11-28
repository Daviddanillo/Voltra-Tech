<?php
require_once 'models/Produto.php';

class MontadorController extends Base {
    public function index() {
        $produtoModel = new Produto($this->pdo);

        // Uma etapa por peça, na ordem da montagem. A placa de vídeo é a única opcional.
        $pecas = [
            'processadores' => 'Processador',
            'placas-mae' => 'Placa-mãe',
            'memorias' => 'Memória',
            'armazenamento' => 'Armazenamento',
            'placas-de-video' => 'Placa de vídeo',
            'fontes' => 'Fonte',
            'gabinetes' => 'Gabinete'
        ];

        $opcoes = [];
        foreach ($pecas as $slug => $nome) {
            $opcoes[$slug] = $produtoModel->listarPorCategoria($slug);
        }

        $titulo = 'Voltra Build: monte seu PC';
        $script_pagina = 'montador.js';
        require 'views/montador.php';
    }
}
