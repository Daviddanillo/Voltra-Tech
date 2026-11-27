<?php
// Baixa a foto oficial de cada produto pelo Google Imagens (SerpApi).
// Roda uma vez, pelo terminal:  php sql/importar_produtos.php
// Para testar com poucos produtos:  php sql/importar_produtos.php 3

// Pelo navegador não roda: assim ninguém gasta as buscas abrindo uma URL
if (php_sapi_name() != 'cli') {
    exit('Rode pelo terminal: php sql/importar_produtos.php');
}

require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../models/Produto.php';

// Ordem de preferência das fotos. As lojas brasileiras usam o padrão de vitrine (produto inteiro, fundo branco);
// o site da marca vem depois porque às vezes traz foto de ambiente ou diagrama. Nada de usados ou marketplaces.
$preferencia = ['pichau', 'kabum', 'terabyte', 'marca', 'amazon'];

$produtoModel = new Produto($pdo);
$produtos = $produtoModel->filtrar(null, '', 0, 999999, 'vendidos');
$limite = (int) ($argv[1] ?? count($produtos));
$atualizados = 0;
$buscas = 0;

foreach ($produtos as $produto) {
    // Já tem foto: pula, para não gastar busca de novo
    if (str_starts_with($produto['imagem'], 'produto-')) {
        continue;
    }
    if ($buscas == $limite) {
        break;
    }

    $resultado = buscarImagens($produto['nome'], $serpapi_chave);
    $buscas++;
    if (isset($resultado['error'])) {
        exit("A SerpApi recusou a busca: {$resultado['error']}\n");
    }

    $foto = escolherFoto($resultado['images_results'] ?? [], $produto['nome'], $preferencia);
    $imagem = $foto ? baixarImagem($foto, $produto['id']) : null;

    if (!$imagem) {
        echo "-  Sem foto confiável: {$produto['nome']}\n";
        continue;
    }

    // Só a foto muda: nome, preço, soquete, consumo e potência continuam os nossos
    $produtoModel->atualizar($produto['id'], [
        $produto['categoria_id'], $produto['nome'], $produto['descricao'], $produto['preco'], $produto['preco_antigo'],
        $produto['estoque'], $produto['soquete'], $produto['consumo_w'], $produto['potencia_w'], $imagem
    ]);
    $atualizados++;
    echo "OK {$produto['nome']} (foto de {$foto['source']})\n";
}

echo "\n$atualizados fotos novas em $buscas buscas.\n";


function buscarImagens($termo, $chave) {
    $url = 'https://serpapi.com/search.json?engine=google_images&gl=br&hl=pt-br'
         . '&q=' . urlencode($termo) . '&api_key=' . $chave;
    $resposta = @file_get_contents($url);
    return $resposta ? json_decode($resposta, true) : [];
}

// Percorre as fontes na ordem de preferência. "marca" é o site do próprio fabricante (ex.: MSI para uma placa MSI).
function escolherFoto($fotos, $nome, $preferencia) {
    foreach ($preferencia as $fonte) {
        foreach ($fotos as $foto) {
            $origem = $foto['source'] ?? '?';
            $da_fonte = $fonte == 'marca' ? stripos($nome, $origem) !== false : stripos($origem, $fonte) !== false;

            // Formato perto do quadrado: descarta banners largos e diagramas compridos
            $proporcao = ($foto['original_width'] ?? 1) / max($foto['original_height'] ?? 1, 1);

            if ($da_fonte && $proporcao >= 0.75 && $proporcao <= 1.35 && mesmoModelo($nome, $foto['title'] ?? '')) {
                return $foto;
            }
        }
    }
    return null;
}

// Confere se a foto é do mesmo produto, e não de uma versão parecida
function mesmoModelo($nome, $titulo) {
    $nome = strtolower($nome);
    $titulo = strtolower($titulo);

    // O modelo (ex.: 5600, G203, B550M-A) precisa aparecer como palavra inteira: "5600" não vale para "5600X".
    // Capacidades como 16GB, 650W ou 3200MHz não contam como modelo.
    preg_match_all('/\b(?=[a-z0-9-]*\d)[a-z0-9-]{3,}\b/', $nome, $palavras);
    foreach ($palavras[0] as $palavra) {
        if (!preg_match('/^[\dx]+(gb|tb|w|mhz|hz|rpm|cm)$/', $palavra)) {
            if (!preg_match('/\b' . preg_quote($palavra, '/') . '\b/', $titulo)) {
                return false;
            }
            break;
        }
    }

    // Versões diferentes do mesmo modelo só valem se estiverem no nosso nome
    foreach (['ti', 'super', 'xt', 'x3d', 'evo', 'pro', 'max', 'mini', 'wifi'] as $versao) {
        if (preg_match("/\b$versao\b/", $titulo) && !preg_match("/\b$versao\b/", $nome)) {
            return false;
        }
    }

    // Anúncio de kit mostra outras peças na foto (ex.: processador junto com placa-mãe)
    return !preg_match('/\b(kit|combo|upgrade|pc gamer|computador)\b|\+/', $titulo);
}

// Tenta a foto original; se for grande demais (mais de 200 KB), usa a versão menor do Google
function baixarImagem($foto, $id) {
    $navegador = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n", 'timeout' => 15]]);

    foreach ([$foto['original'] ?? '', $foto['thumbnail'] ?? ''] as $url) {
        $conteudo = $url ? @file_get_contents($url, false, $navegador) : false;
        $info = $conteudo ? @getimagesizefromstring($conteudo) : false;

        if ($info && $info[0] >= 300 && strlen($conteudo) <= 200 * 1024 && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP])) {
            $extensao = $info[2] == IMAGETYPE_JPEG ? 'jpg' : image_type_to_extension($info[2], false);
            $nome = 'produto-' . $id . '.' . $extensao;
            file_put_contents(__DIR__ . '/../assets/img/produtos/' . $nome, $conteudo);
            return $nome;
        }
    }
    return null;
}
