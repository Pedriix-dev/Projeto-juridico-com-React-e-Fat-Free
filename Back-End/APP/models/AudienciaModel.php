<?php

namespace APP\models;

final class AudienciaModel{

    private $id;
    private $processo_id;
    private $vara;
    private $tipo;
    private $data_audiencia;
    private $hora;

    public function getId(){
        return $this->id;
    }
    public function setId($id): AudienciaModel{
        $this->id = $id;
        return $this;
    }

    public function getProcessoId(){
        return $this->processo_id;
    }
    public function setProcessoId($processo_id): AudienciaModel{
        $this->processo_id = $processo_id;
        return $this;
    }

    public function getVara(){
        return $this->vara;
    }
    public function setVara($vara): AudienciaModel{
        $this->vara = $vara;
        return $this;
    }

    public function getTipo(){
        return $this->tipo;
    }
    public function setTipo($tipo): AudienciaModel{
        $this->tipo = $tipo;
        return $this;
    }

    public function getDataAudiencia(){
        return $this->data_audiencia;
    }
    public function setDataAudiencia($data_audiencia): AudienciaModel{
        $this->data_audiencia = $data_audiencia;
        return $this;
    }

    public function getHora(){
        return $this->hora;
    }
    public function setHora($hora): AudienciaModel{
        $this->hora = $hora;
        return $this;
    }

}

?>
