<?php

namespace App\Controller;

use App\DAO\FuncionarioDAO;
use App\Model\Funcionario;

class FuncionarioController
{
    private FuncionarioDAO $dao;

    public function __construct()
    {
        $this->dao = new FuncionarioDAO();
    }

    public function listar($mensagem = '')
    {
        $funcionarios = $this->dao->listar();
        include __DIR__.'/../../view/funcionario/listar.php';
    }

    public function novo()
    {
        $funcionario = new Funcionario();
        $erro = '';
        include __DIR__.'/../../view/funcionario/form.php';
    }

    public function salvar()
    {
        $funcionario = $this->montarFuncionario();
        $erro = $this->validar($funcionario);

        if ($erro == '') {
            try {
                $this->dao->inserir($funcionario);
                header('Location: funcionario.php?acao=listar');
                exit;
            } catch (\PDOException $e) {
                $erro = $this->mensagemDeErro($e);
            }
        }

        include __DIR__.'/../../view/funcionario/form.php';
    }

    public function editar()
    {
        $funcionario = $this->dao->buscarPorId((int) ($_GET['id'] ?? 0));

        if (!$funcionario) {
            $this->listar('Funcionário não encontrado.');

            return;
        }

        $erro = '';
        include __DIR__.'/../../view/funcionario/form.php';
    }

    public function atualizar()
    {
        $funcionario = $this->montarFuncionario();
        $erro = $this->validar($funcionario);

        if ($erro == '') {
            try {
                $this->dao->atualizar($funcionario);
                header('Location: funcionario.php?acao=listar');
                exit;
            } catch (\PDOException $e) {
                $erro = $this->mensagemDeErro($e);
            }
        }

        include __DIR__.'/../../view/funcionario/form.php';
    }

    public function excluir()
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->dao->excluir($id);
            header('Location: funcionario.php?acao=listar');
            exit;
        } catch (\PDOException $e) {
            if ($e->getCode() == '23503') {
                $this->listar('Não é possível excluir: este funcionário já tem atendimentos.');
            } else {
                $this->listar('Erro ao excluir o funcionário.');
            }
        }
    }

    private function montarFuncionario()
    {
        $funcionario = new Funcionario();
        $funcionario->id = (int) ($_POST['id'] ?? 0);
        $funcionario->nome = trim($_POST['nome'] ?? '');
        $funcionario->setor = trim($_POST['setor'] ?? '');
        $funcionario->email = trim($_POST['email'] ?? '');

        return $funcionario;
    }

    private function validar(Funcionario $funcionario)
    {
        if ($funcionario->nome == '' || $funcionario->setor == '' || $funcionario->email == '') {
            return 'Preencha todos os campos.';
        }

        if (!filter_var($funcionario->email, FILTER_VALIDATE_EMAIL)) {
            return 'Email inválido.';
        }

        return '';
    }

    private function mensagemDeErro(\PDOException $e)
    {
        if ($e->getCode() == '23505') {
            return 'Este email já está cadastrado.';
        }

        return 'Erro ao salvar o funcionário.';
    }
}
