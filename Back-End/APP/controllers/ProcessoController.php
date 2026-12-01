<?php

namespace APP\controllers;

use APP\DAO\ProcessoDAO;
use APP\models\ProcessoModel;

final class ProcessoController extends Controller
{
    public function listar(\Base $f3, array $params)
    {
        $procDAO = new ProcessoDAO();

        $this->retornar([
            'status' => 200,
            'message' => 'Processos encontrados com sucesso!',
            'data' => $procDAO->listarTodos(),
        ]);
    }

    // monta o model com os dados que vieram do front
    private function montarModel($data)
    {
        $proc = new ProcessoModel();
        $proc
            ->setNumeroProcesso($data['numero_processo'])
            ->setClienteId($data['cliente_id'])
            ->setDescricao($data['descricao'] ?? null)
            ->setStatus($data['status'] ?? 'Em andamento')
            ->setAdvogados($data['advogados'] ?? []);
        return $proc;
    }

    public function inserir(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['numero_processo']) || empty($data['cliente_id'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o número do processo e o cliente'], 400);
            return;
        }

        $procDAO = new ProcessoDAO();

        try {
            $procDAO->inserir($this->montarModel($data));
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um processo com esse número'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Processo inserido com sucesso',
            'data' => $data,
        ]);
    }

    public function alterar(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['numero_processo']) || empty($data['cliente_id'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o número do processo e o cliente'], 400);
            return;
        }

        $proc = $this->montarModel($data);
        $proc->setId(intval($params['id']));

        $procDAO = new ProcessoDAO();

        try {
            $procDAO->alterar($proc);
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um processo com esse número'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Processo alterado com sucesso',
            'data' => $data,
        ]);
    }

    public function deletar(\Base $f3, array $params)
    {
        $procDAO = new ProcessoDAO();
        $procDAO->deletar(intval($params['id']));

        $this->retornar([
            'status' => 200,
            'message' => 'Processo excluído com sucesso',
        ]);
    }
}

?>
