<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    //Busca todos os tecnicos
    public function listarTodos(): array{
        $sql = "SELECT * FROM {$this->tabela} ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    //Busca todos os tecnicos ativos
    public function listarAtivos(string $ativo): array
    {
        $sql = "SELECT * FROM tecnicos WHERE ativo = :ativo ORDER BY id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':ativo', $ativo, PDO::PARAM_BOOL);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Criar tecnico
    public function criar(string $nome, string $especialidade): bool
    {
        $sql = "INSERT INTO tecnicos(nome, especialidade) VALUES (:nome, :especialidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }
}
