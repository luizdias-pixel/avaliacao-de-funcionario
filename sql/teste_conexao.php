<?php

require __DIR__.'/../vendor/autoload.php';

use App\DAO\Conexao;

try {
    $pdo = Conexao::getConexao();
    echo 'Conectou!';
} catch (PDOException $e) {
    echo 'Erro: '.$e->getMessage();
}
