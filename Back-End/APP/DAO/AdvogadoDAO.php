<?php

namespace APP\DAO;

use APP\models\AdvogadoModel;
use PDO;

class AdvogadoDAO extends conexao{

    public function __construct(){
        parent::__construct();
    }

    public function listarTodos(): array{
        return $this->pdo->query("select * from advogados order by nome")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir(AdvogadoModel $adv): void{
        $statement = $this->pdo->prepare("insert into advogados(nome, oab, email) values (:nome, :oab, :email)");
        $statement->execute([
            "nome" => $adv->getNome(),
            "oab" => $adv->getOab(),
            "email" => $adv->getEmail()
        ]);
    }

    public function alterar(AdvogadoModel $adv): void{
        $statement = $this->pdo->prepare("update advogados set nome = :nome, oab = :oab, email = :email where id = :id");
        $statement->execute([
            "nome" => $adv->getNome(),
            "oab" => $adv->getOab(),
            "email" => $adv->getEmail(),
            "id" => $adv->getId()
        ]);
    }

    public function deletar(int $id): void{
        $statement = $this->pdo->prepare("delete from advogados where id = :id");
        $statement->execute(["id" => $id]);
    }

}

?>
