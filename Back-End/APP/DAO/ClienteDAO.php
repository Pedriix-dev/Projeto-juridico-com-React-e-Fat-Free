<?php

namespace APP\DAO;

use APP\models\ClienteModel;
use PDO;

class ClienteDAO extends conexao{

    public function __construct(){
        parent::__construct();
    }

    public function listarTodos(): array{
        return $this->pdo->query("select * from clientes order by nome")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir(ClienteModel $cli): void{
        $statement = $this->pdo->prepare("insert into clientes(nome, email, telefone) values (:nome, :email, :telefone)");
        $statement->execute([
            "nome" => $cli->getNome(),
            "email" => $cli->getEmail(),
            "telefone" => $cli->getTelefone()
        ]);
    }

    public function alterar(ClienteModel $cli): void{
        $statement = $this->pdo->prepare("update clientes set nome = :nome, email = :email, telefone = :telefone where id = :id");
        $statement->execute([
            "nome" => $cli->getNome(),
            "email" => $cli->getEmail(),
            "telefone" => $cli->getTelefone(),
            "id" => $cli->getId()
        ]);
    }

    public function deletar(int $id): void{
        $statement = $this->pdo->prepare("delete from clientes where id = :id");
        $statement->execute(["id" => $id]);
    }

}

?>
