<?php
require_once 'models/Produto.php';
require_once 'models/Categoria.php';

class AdminController {
    private $pdo;

    // Barra quem não é admin antes de qualquer ação
    public function __construct($pdo) {
        exigir_admin();
        $this->pdo = $pdo;
    }

    public function index() {
        $produtoModel = new Produto($this->pdo);
        $categoriaModel = new Categoria($this->pdo);

        $busca = trim($_GET['busca'] ?? '');
        $categoria_id = (int) ($_GET['categoria'] ?? 0);
        $produtos = $produtoModel->filtrar($categoria_id, $busca, 0, 999999, 'vendidos');
        $categorias = $categoriaModel->listar();
        $nomes_categoria = array_column($categorias, 'nome', 'id');
        $resumo = $produtoModel->contarResumo();

        $editando = [];
        if (isset($_GET['editar'])) {
            $editando = $produtoModel->buscar((int) $_GET['editar']) ?: [];
        }

        // Mensagem deixada pela última ação, mostrada uma vez só
        $mensagem = $_SESSION['admin_mensagem'] ?? '';
        $erro = $_SESSION['admin_erro'] ?? '';
        unset($_SESSION['admin_mensagem'], $_SESSION['admin_erro']);

        $titulo = 'Painel de produtos';
        require 'views/admin.php';
    }

    public function salvar() {
        $id = (int) $_POST['id'];
        $preco = (float) $_POST['preco'];
        $preco_antigo = (float) $_POST['preco_antigo'];
        $imagem = $_POST['imagem_atual'];

        if (!empty($_FILES['imagem']['name'])) {
            $imagem = $this->salvarImagem($_FILES['imagem']);
        }

        if (trim($_POST['nome']) == '' || $preco <= 0 || $preco_antigo < $preco) {
            $this->voltar('', 'Preencha o nome e um preço válido. O preço antigo não pode ser menor que o atual.');
        }
        if (!$imagem) {
            $this->voltar('', 'Envie uma imagem JPG, PNG ou WEBP com até 200 KB.');
        }

        // Campos vazios viram NULL: soquete só existe em CPU e placa-mãe, potência só em fonte
        $dados = [
            (int) $_POST['categoria_id'], trim($_POST['nome']), trim($_POST['descricao']), $preco, $preco_antigo,
            (int) $_POST['estoque'], trim($_POST['soquete']) ?: null, (int) $_POST['consumo_w'] ?: null,
            (int) $_POST['potencia_w'] ?: null, $imagem
        ];

        $produtoModel = new Produto($this->pdo);
        if ($id) {
            $produtoModel->atualizar($id, $dados);
        } else {
            $produtoModel->inserir($dados);
        }
        $this->voltar('Produto salvo.', '');
    }

    public function excluir() {
        $produtoModel = new Produto($this->pdo);

        if ($produtoModel->excluir((int) $_POST['id'])) {
            $this->voltar('Produto excluído.', '');
        }
        $this->voltar('', 'Este produto já tem pedidos. Para tirá-lo da loja, zere o estoque.');
    }

    // Confere se é mesmo uma imagem antes de guardar, e dá um nome novo ao arquivo
    private function salvarImagem($arquivo) {
        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

        if (!in_array($extensao, ['jpg', 'jpeg', 'png', 'webp']) || $arquivo['size'] > 200 * 1024
            || !getimagesize($arquivo['tmp_name'])) {
            return false;
        }

        $nome = uniqid('produto-') . '.' . $extensao;
        move_uploaded_file($arquivo['tmp_name'], 'assets/img/produtos/' . $nome);
        return $nome;
    }

    private function voltar($mensagem, $erro) {
        $_SESSION['admin_mensagem'] = $mensagem;
        $_SESSION['admin_erro'] = $erro;
        header('Location: admin.php');
        exit;
    }
}
