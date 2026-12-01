<?php

namespace APP\controllers;

use APP\DAO\AdvogadoDAO;
use APP\models\AdvogadoModel;

final class AdvogadoController extends Controller
{
    public function listar(\Base $f3, array $params)
    {
        $advDAO = new AdvogadoDAO();

        $this->retornar([
            'status' => 200,
            'message' => 'Advogados encontrados com sucesso!',
            'data' => $advDAO->listarTodos(),
        ]);
    }

    public function inserir(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['nome']) || empty($data['oab'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o nome e a OAB'], 400);
            return;
        }

        $adv = new AdvogadoModel();
        $adv
            ->setNome($data['nome'])
            ->setOab($data['oab'])
            ->setEmail($data['email'] ?? null);

        $advDAO = new AdvogadoDAO();

        try {
            $advDAO->inserir($adv);
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um advogado com essa OAB'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Advogado inserido com sucesso',
            'data' => $data,
        ]);
    }

    public function alterar(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        if (empty($data['nome']) || empty($data['oab'])) {
            $this->retornar(['status' => 400, 'message' => 'Informe o nome e a OAB'], 400);
            return;
        }

        $adv = new AdvogadoModel();
        $adv
            ->setId(intval($params['id']))
            ->setNome($data['nome'])
            ->setOab($data['oab'])
            ->setEmail($data['email'] ?? null);

        $advDAO = new AdvogadoDAO();

        try {
            $advDAO->alterar($adv);
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um advogado com essa OAB'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Advogado alterado com sucesso',
            'data' => $data,
        ]);
    }

    public function deletar(\Base $f3, array $params)
    {
        $advDAO = new AdvogadoDAO();

        try {
            $advDAO->deletar(intval($params['id']));
        } catch (\PDOException $e) {
            $this->retornar(['status' => 400, 'message' => 'Não é possível excluir: esse advogado tem um usuário de login'], 400);
            return;
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Advogado excluído com sucesso',
        ]);
    }
}

?>
