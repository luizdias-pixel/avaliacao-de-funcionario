<?php

use App\DAO\FuncionarioDAO;
use App\Model\Funcionario;

require 'vendor/autoload.php';

$dao = new FuncionarioDAO();

$f = new Funcionario();
$f->nome = 'Luiz Dias';
$f->setor = 'vendas';
$f->email = 'Luiz'.time().'@teste.com';
$id = $dao->inserir($f);

echo "Inserido com o id: $id <br>";
echo '<pre>';
print_r($dao->listar());
echo '</pre>';

$f2 = $dao->buscarPorid($id);
$f2->nome = 'Luiz Barros';
$dao->atualizar($f2);

echo '<pre>';
print_r($dao->buscarPorid($id));
echo '</pre>';

$dao->excluir($id);
var_dump($dao->buscarPorid($id));
