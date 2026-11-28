<?php
// Tudo o que fala com a SerpApi. Usada pelo painel admin e pelo importador do terminal.
class SerpApi {
    public $erro = '';

    // Ordem de preferência das fotos: vitrine das lojas (produto inteiro, fundo branco), depois o site da marca
    private $preferencia = ['pichau', 'kabum', 'terabyte', 'marca', 'amazon'];

    // Fotos do produto que passaram nos filtros, da fonte preferida para a menos preferida
    public function fotos($nome) {
        $fotos = $this->buscar('google_images', $nome)['images_results'] ?? [];
        $boas = [];
        foreach ($this->preferencia as $fonte) {
            foreach ($fotos as $foto) {
                $origem = $foto['source'] ?? '?';
                $da_fonte = $fonte == 'marca' ? stripos($nome, $origem) !== false : stripos($origem, $fonte) !== false;
                // Formato perto do quadrado: descarta banners largos e diagramas compridos
                $proporcao = ($foto['original_width'] ?? 1) / max($foto['original_height'] ?? 1, 1);

                if ($da_fonte && $proporcao >= 0.75 && $proporcao <= 1.35 && $this->mesmoModelo($nome, $foto['title'] ?? '')) {
                    $boas[] = $foto;
                }
            }
        }
        return $boas;
    }

    // As 3 ofertas mais baratas do mesmo modelo no Google Shopping
    public function precos($nome) {
        $ofertas = array_filter($this->buscar('google_shopping', $nome)['shopping_results'] ?? [], function ($oferta) use ($nome) {
            return isset($oferta['extracted_price']) && $this->mesmoModelo($nome, $oferta['title']);
        });
        usort($ofertas, fn($a, $b) => $a['extracted_price'] <=> $b['extracted_price']);
        return array_slice($ofertas, 0, 3);
    }

    // Tenta a foto original; se for grande demais (mais de 200 KB), usa a versão menor do Google
    public function baixarFoto($foto, $nome) {
        $navegador = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n", 'timeout' => 15]]);

        foreach ([$foto['original'] ?? '', $foto['thumbnail'] ?? ''] as $url) {
            $conteudo = $url ? @file_get_contents($url, false, $navegador) : false;
            $info = $conteudo ? @getimagesizefromstring($conteudo) : false;

            if ($info && $info[0] >= 300 && strlen($conteudo) <= 200 * 1024 && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP])) {
                $nome .= $info[2] == IMAGETYPE_JPEG ? '.jpg' : image_type_to_extension($info[2]);
                file_put_contents(__DIR__ . '/../assets/img/produtos/' . $nome, $conteudo);
                return $nome;
            }
        }
        return null;
    }

    // Cada resposta fica salva em cache/: repetir a mesma busca não gasta requisição do plano
    private function buscar($motor, $termo) {
        $arquivo = __DIR__ . '/../cache/' . md5($motor . $termo) . '.json';

        if (!file_exists($arquivo)) {
            require __DIR__ . '/../includes/config.php';
            $url = "https://serpapi.com/search.json?engine=$motor&google_domain=google.com.br&gl=br&hl=pt-br&q=" . urlencode($termo) . "&api_key=$serpapi_chave";
            $resposta = @file_get_contents($url);
            if (!$resposta) {
                $this->erro = 'A SerpApi não respondeu. Confira a chave em includes/config.php e o limite do plano.';
                return [];
            }
            file_put_contents($arquivo, $resposta);
        }
        return json_decode(file_get_contents($arquivo), true);
    }

    // Confere se o anúncio é do mesmo produto, e não de uma versão parecida
    private function mesmoModelo($nome, $titulo) {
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

        // Kit mostra outras peças na foto e tem outro preço; usado também não serve de referência
        return !preg_match('/\b(kit|combo|upgrade|pc gamer|computador|usado|seminovo)\b|\+/', $titulo);
    }
}
