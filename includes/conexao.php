<?php
// Toda página começa por aqui: conecta ao banco e abre a sessão
require __DIR__ . '/config.php';

$pdo = new PDO("mysql:host=$db_host;dbname=$db_nome;charset=utf8mb4", $db_usuario, $db_senha);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

session_start();
require __DIR__ . '/funcoes.php';
