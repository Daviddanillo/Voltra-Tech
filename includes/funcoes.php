<?php
// 1234.5 vira "R$ 1.234,50"
function brl($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Impede que um texto digitado vire código dentro da página
function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function exigir_login() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: conta.php');
        exit;
    }
}

function exigir_admin() {
    if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
        header('Location: index.php');
        exit;
    }
}
