<?php
// Models e controllers herdam esta classe para receber a conexão com o banco
class Base {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
}
