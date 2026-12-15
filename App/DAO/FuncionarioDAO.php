<?php

namespace App\DAO;

use App\Model\Funcionario;

class FuncionarioDAO
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexao::getConexao();
    }

    public function inserir(Funcionario $funcionario)
    {
        $sql = 'INSERT INTO funcionario (nome, setor, email) VALUES (?, ?, ?) RETURNING id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$funcionario->nome, $funcionario->setor, $funcionario->email]);

        return $stmt->fetchColumn();
    }

    public function listar()
    {
        $stmt = $this->pdo->query(' SELECT * FROM funcionario ORDER BY nome');

        return $stmt->fetchAll(\PDO::FETCH_CLASS, Funcionario::class);
    }

    public function buscarPorid(int $id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM funcionario WHERE id = ? ');
        $stmt->execute([$id]);

        return $stmt->fetchObject(Funcionario::class);
    }

    public function atualizar(Funcionario $funcionario)
    {
        $sql = 'UPDATE funcionario SET nome = ?, setor = ?, email = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $funcionario->nome,
            $funcionario->setor,
            $funcionario->email,
            $funcionario->id,
        ]);
    }

    public function excluir(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM funcionario WHERE id = ?');

        return $stmt->execute([$id]);
    }
}
