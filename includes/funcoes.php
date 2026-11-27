<?php
// Funções de apoio usadas por controllers e views

// Formata um número como dinheiro: 1234.5 vira "R$ 1.234,50"
function brl($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Protege a saída no HTML contra código malicioso
function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Só deixa passar quem está logado
function exigir_login() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: conta.php');
        exit;
    }
}

// Só deixa passar o administrador (RN10)
function exigir_admin() {
    if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
        header('Location: index.php');
        exit;
    }
}
