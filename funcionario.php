<?php

use App\Controller\FuncionarioController;

require 'vendor/autoload.php';
$controller = new FuncionarioController();
$acao = $_GET['acao'] ?? 'listar';

switch ($acao) {
    case 'listar':
        $controller->listar();
        break;
    case 'novo':
        $controller->novo();
        break;
    case 'salvar':
        $controller->salvar();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'atualizar':
        $controller->atualizar();
        break;
    case 'excluir':
        $controller->excluir();
        break;
    default:
        $controller->listar();
        break;
}
