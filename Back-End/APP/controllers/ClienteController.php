<?php

namespace APP\controllers;

use APP\DAO\ClienteDAO;
use APP\models\ClienteModel;

final class ClienteController extends Controller
{
    public function listar(\Base $f3, array $params)
    {
        $cliDAO = new ClienteDAO();

        $this->retornar([
            'status' => 200,
            'message' => 'Clientes encontrados com sucesso!',
            'data' => $cliDAO->listarTodos(),
        ]);
    }

    public function inserir(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['nome'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o nome do cliente'], 400);
            return;
        }

        $cli = new ClienteModel();
        $cli
            ->setNome($data['nome'])
            ->setEmail($data['email'] ?? null)
            ->setTelefone($data['telefone'] ?? null);

        $cliDAO = new ClienteDAO();
        $cliDAO->inserir($cli);

        $this->retornar([
            'status' => 200,
            'message' => 'Cliente inserido com sucesso',
            'data' => $data,
        ]);
    }

    public function alterar(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['nome'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o nome do cliente'], 400);
            return;
        }

        $cli = new ClienteModel();
        $cli
            ->setId(intval($params['id']))
            ->setNome($data['nome'])
            ->setEmail($data['email'] ?? null)
            ->setTelefone($data['telefone'] ?? null);

        $cliDAO = new ClienteDAO();
        $cliDAO->alterar($cli);

        $this->retornar([
            'status' => 200,
            'message' => 'Cliente alterado com sucesso',
            'data' => $data,
        ]);
    }

    public function deletar(\Base $f3, array $params)
    {
        $cliDAO = new ClienteDAO();

        try {
            $cliDAO->deletar(intval($params['id']));
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Não é possível excluir: o cliente tem processos cadastrados'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Cliente excluído com sucesso',
        ]);
    }
}

?>
