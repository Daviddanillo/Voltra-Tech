<?php
// Baixa pela SerpApi a foto de cada produto que ainda não tem uma.
// Rode pelo terminal: php sql/importar_produtos.php   (para testar com poucos: php sql/importar_produtos.php 3)

// Pelo navegador não roda: assim ninguém gasta as buscas abrindo uma URL
if (php_sapi_name() != 'cli') {
    exit('Rode pelo terminal: php sql/importar_produtos.php');
}

require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../models/Produto.php';
require __DIR__ . '/../models/SerpApi.php';

$produtoModel = new Produto($pdo);
$serp = new SerpApi();
$limite = (int) ($argv[1] ?? 999);
$atualizados = 0;

foreach ($produtoModel->filtrar(null, '', 0, 999999, 'vendidos') as $produto) {
    if (str_starts_with($produto['imagem'], 'produto-')) {
        continue;
    }
    if ($limite-- == 0) {
        break;
    }

    $imagem = null;
    foreach ($serp->fotos($produto['nome']) as $foto) {
        if ($imagem = $serp->baixarFoto($foto, 'produto-' . $produto['id'])) {
            break;
        }
    }
    if ($serp->erro) {
        exit($serp->erro . "\n");
    }

    if ($imagem) {
        $produtoModel->trocarImagem($produto['id'], $imagem);
        $atualizados++;
    }
    echo ($imagem ? 'OK ' : '-  Sem foto confiável: ') . $produto['nome'] . "\n";
}

echo "\n$atualizados fotos novas.\n";
