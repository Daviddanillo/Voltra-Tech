<?php
require_once 'models/Produto.php';

// Página da apresentação do projeto: componentes do site, wireframes e documentação
class ApresentacaoController extends Base {
    public function index($aba) {
        // Só três abas existem; qualquer outro valor abre a primeira
        if (!in_array($aba, ['componentes', 'wireframes', 'docs'], true)) {
            $aba = 'componentes';
        }
        $titulo = 'Apresentação do projeto';

        if ($aba == 'componentes') {
            // Cards reais: um em oferta, o mais vendido fora da oferta e uma cópia dele sem estoque
            $produtoModel = new Produto($this->pdo);
            $exemplos = array_slice($produtoModel->listarOfertas(), 0, 1);
            foreach ($produtoModel->listarMaisVendidos(10) as $produto) {
                if (!$produto['em_oferta']) {
                    $exemplos[] = $produto;
                    break;
                }
            }
            if ($exemplos) {
                $esgotado = end($exemplos);
                $esgotado['estoque'] = 0;
                $exemplos[] = $esgotado;
            }
        }

        if ($aba == 'wireframes') {
            // Lista gerada pelo tools/wireframes.js; sem ela a aba mostra como gerar
            $arquivo = 'assets/img/wireframes/paginas.json';
            $paginas = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : null;
        }

        if ($aba == 'docs') {
            // O botão "Baixar PDF" só aparece depois que o PDF for gerado em docs/
            $pdfs = glob('docs/*.pdf');
        }

        require 'views/apresentacao.php';
    }
}
