<?php

namespace APP\controllers;

use APP\DAO\AudienciaDAO;
use APP\models\AudienciaModel;

final class AudienciaController extends Controller
{
    public function listar(\Base $f3, array $params)
    {
        $audDAO = new AudienciaDAO();

        $this->retornar([
            'status' => 200,
            'message' => 'Audiências encontradas com sucesso!',
            'data' => $audDAO->listarTodas(),
        ]);
    }

    private function montarModel($data)
    {
        $aud = new AudienciaModel();
        $aud
            ->setProcessoId($data['processo_id'])
            ->setVara($data['vara'])
            ->setTipo($data['tipo'])
            ->setDataAudiencia($data['data_audiencia'])
            ->setHora($data['hora']);
        return $aud;
    }

    private function camposVazios($data)
    {
        return empty($data['processo_id']) || empty($data['vara']) || empty($data['tipo'])
            || empty($data['data_audiencia']) || empty($data['hora']);
    }

    public function inserir(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if ($this->camposVazios($data)) {
            $this->retornar(['status' => 400, 'message' => 'Preencha todos os campos'], 400);
            return;
        }

        $audDAO = new AudienciaDAO();
        $audDAO->inserir($this->montarModel($data));

        $this->retornar([
            'status' => 200,
            'message' => 'Audiência inserida com sucesso',
            'data' => $data,
        ]);
    }

    public function alterar(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if ($this->camposVazios($data)) {
            $this->retornar(['status' => 400, 'message' => 'Preencha todos os campos'], 400);
            return;
        }

        $aud = $this->montarModel($data);
        $aud->setId(intval($params['id']));

        $audDAO = new AudienciaDAO();
        $audDAO->alterar($aud);

        $this->retornar([
            'status' => 200,
            'message' => 'Audiência alterada com sucesso',
            'data' => $data,
        ]);
    }

    public function deletar(\Base $f3, array $params)
    {
        $audDAO = new AudienciaDAO();
        $audDAO->deletar(intval($params['id']));

        $this->retornar([
            'status' => 200,
            'message' => 'Audiência excluída com sucesso',
        ]);
    }
}

?>
