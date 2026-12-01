<?php

namespace APP\models;

final class ProcessoModel{

    private $id;
    private $numero_processo;
    private $cliente_id;
    private $descricao;
    private $status;
    private $advogados;

    public function getId(){
        return $this->id;
    }
    public function setId($id): ProcessoModel{
        $this->id = $id;
        return $this;
    }

    public function getNumeroProcesso(){
        return $this->numero_processo;
    }
    public function setNumeroProcesso($numero_processo): ProcessoModel{
        $this->numero_processo = $numero_processo;
        return $this;
    }

    public function getClienteId(){
        return $this->cliente_id;
    }
    public function setClienteId($cliente_id): ProcessoModel{
        $this->cliente_id = $cliente_id;
        return $this;
    }

    public function getDescricao(){
        return $this->descricao;
    }
    public function setDescricao($descricao): ProcessoModel{
        $this->descricao = $descricao;
        return $this;
    }

    public function getStatus(){
        return $this->status;
    }
    public function setStatus($status): ProcessoModel{
        $this->status = $status;
        return $this;
    }

    public function getAdvogados(){
        return $this->advogados;
    }
    public function setAdvogados($advogados): ProcessoModel{
        $this->advogados = $advogados;
        return $this;
    }

}

?>
