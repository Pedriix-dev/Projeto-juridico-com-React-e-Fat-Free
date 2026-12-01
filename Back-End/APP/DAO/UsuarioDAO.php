<?php

namespace APP\DAO;

use PDO;

class UsuarioDAO extends conexao{

    public function __construct(){
        parent::__construct();
    }

    // busca o usuario pelo email (para o login), junto com o advogado dele (um para um)
    public function buscarPorEmail($email){
        $statement = $this->pdo->prepare("select u.*, a.nome as advogado_nome, a.oab
            from usuarios u
            inner join advogados a on a.id = u.advogado_id
            where u.email = :email");
        $statement->execute(["email" => $email]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorToken($token){
        $statement = $this->pdo->prepare("select id, nome, email from usuarios where token = :token");
        $statement->execute(["token" => $token]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    // cadastro: cria o advogado e o usuario ligado a ele (um para um)
    public function cadastrar($nome, $email, $senha, $oab){
        // transacao: ou grava os dois, ou nao grava nenhum
        $this->pdo->beginTransaction();

        try {
            $statement = $this->pdo->prepare("insert into advogados(nome, oab, email) values (:nome, :oab, :email)");
            $statement->execute([
                "nome" => $nome,
                "oab" => $oab,
                "email" => $email
            ]);

            $advogadoId = $this->pdo->lastInsertId();

            $statement = $this->pdo->prepare("insert into usuarios(nome, email, senha_hash, advogado_id) values (:nome, :email, :senha_hash, :advogado_id)");
            $statement->execute([
                "nome" => $nome,
                "email" => $email,
                "senha_hash" => password_hash($senha, PASSWORD_DEFAULT),
                "advogado_id" => $advogadoId
            ]);

            $this->pdo->commit();
        } catch (\PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function emailExiste($email){
        $statement = $this->pdo->prepare("select id from usuarios where email = :email");
        $statement->execute(["email" => $email]);
        return $statement->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    public function oabExiste($oab){
        $statement = $this->pdo->prepare("select id from advogados where oab = :oab");
        $statement->execute(["oab" => $oab]);
        return $statement->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    public function salvarToken($id, $token){
        $statement = $this->pdo->prepare("update usuarios set token = :token where id = :id");
        $statement->execute([
            "token" => $token,
            "id" => $id
        ]);
    }

}

?>
