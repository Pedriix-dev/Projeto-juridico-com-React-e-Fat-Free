<?php

namespace APP\models;

final class ClienteModel{

    private $id;
    private $nome;
    private $email;
    private $telefone;

    public function getId(){
        return $this->id;
    }
    public function setId($id): ClienteModel{
        $this->id = $id;
        return $this;
    }

    public function getNome(){
        return $this->nome;
    }
    public function setNome($nome): ClienteModel{
        $this->nome = $nome;
        return $this;
    }

    public function getEmail(){
        return $this->email;
    }
    public function setEmail($email): ClienteModel{
        $this->email = $email;
        return $this;
    }

    public function getTelefone(){
        return $this->telefone;
    }
    public function setTelefone($telefone): ClienteModel{
        $this->telefone = $telefone;
        return $this;
    }

}

?>
