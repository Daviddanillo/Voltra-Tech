<?php
// Toda página começa por aqui: conecta ao banco, abre a sessão e carrega as funções e a classe Base
require __DIR__ . '/config.php';
require __DIR__ . '/funcoes.php';
require __DIR__ . '/Base.php';

$pdo = new PDO("mysql:host=$db_host;dbname=$db_nome;charset=utf8mb4", $db_usuario, $db_senha, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
session_start();
