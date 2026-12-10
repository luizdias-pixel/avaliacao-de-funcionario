<?php

namespace App\DAO;

class Conexao
{
    public const HOST = 'localhost';
    public const PORT = '5432';
    public const DBNAME = 'avaliacao';
    public const USER = 'postgres';
    public const PASSWORD = '123';

    public static function getConexao()
    {
        $dsn = 'pgsql:host='.self::HOST.';port='.self::PORT.';dbname='.self::DBNAME;

        $pdo = new \PDO($dsn, self::USER, self::PASSWORD);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
