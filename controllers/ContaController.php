<?php
require_once 'models/Usuario.php';

class ContaController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index($erro_login = '', $erro_cadastro = '') {
        $titulo = 'Entrar ou cadastrar';
        $voltar = $_GET['voltar'] ?? $_POST['voltar'] ?? '';
        require 'views/conta.php';
    }

    public function entrar() {
        $usuarioModel = new Usuario($this->pdo);
        $usuario = $usuarioModel->buscarPorEmail(trim($_POST['email']));

        if (!$usuario || !password_verify($_POST['senha'], $usuario['senha_hash'])) {
            $this->index('E-mail ou senha incorretos.');
            return;
        }

        $this->iniciarSessao($usuario['id'], $usuario['nome'], $usuario['tipo']);
    }

    public function cadastrar() {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = $_POST['senha'];
        $usuarioModel = new Usuario($this->pdo);

        if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'Preencha o nome e um e-mail válido.';
        } elseif (strlen($senha) < 8) {
            $erro = 'A senha precisa ter pelo menos 8 caracteres.';
        } elseif ($senha != $_POST['confirmacao']) {
            $erro = 'As senhas não são iguais.';
        } elseif ($usuarioModel->buscarPorEmail($email)) {
            $erro = 'Este e-mail já está cadastrado.';
        }

        if (isset($erro)) {
            $this->index('', $erro);
            return;
        }

        $id = $usuarioModel->cadastrar($nome, $email, trim($_POST['telefone']), $senha);
        $this->iniciarSessao($id, $nome, 'cliente');
    }

    public function sair() {
        session_destroy();
        header('Location: index.php');
    }

    // Quem veio do carrinho volta para ele depois de entrar
    private function iniciarSessao($id, $nome, $tipo) {
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_tipo'] = $tipo;

        if ($_POST['voltar'] == 'carrinho') {
            header('Location: carrinho.php');
        } else {
            header('Location: index.php');
        }
    }
}
