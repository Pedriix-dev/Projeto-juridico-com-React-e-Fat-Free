<?php

namespace APP\models;

final class AdvogadoModel{

    private $id;
    private $nome;
    private $oab;
    private $email;

    public function getId(){
        return $this->id;
    }
    public function setId($id): AdvogadoModel{
        $this->id = $id;
        return $this;
    }

    public function getNome(){
        return $this->nome;
    }
    public function setNome($nome): AdvogadoModel{
        $this->nome = $nome;
        return $this;
    }

    public function getOab(){
        return $this->oab;
    }
    public function setOab($oab): AdvogadoModel{
        $this->oab = $oab;
        return $this;
    }

    public function getEmail(){
        return $this->email;
    }
    public function setEmail($email): AdvogadoModel{
        $this->email = $email;
        return $this;
    }

}

?>
