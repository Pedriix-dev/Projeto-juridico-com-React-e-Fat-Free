<?php

namespace APP\controllers;

use APP\DAO\UsuarioDAO;

// nao usa o beforeroute, porque para fazer login e cadastro ainda nao tem token
final class LoginController extends Controller
{
    public function beforeroute(\Base $f3)
    {
        // vazio de proposito: login e cadastro nao exigem token
    }

    public function login(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        $email = $data['email'] ?? '';
        $senha = $data['senha'] ?? '';

        $usuarioDAO = new UsuarioDAO();
        $usuario = $usuarioDAO->buscarPorEmail($email);

        // password_verify compara a senha digitada com a senha criptografada do banco
        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
            $this->retornar([
                'status' => 401,
                'message' => 'E-mail ou senha incorretos',
            ], 401);
            return;
        }

        // gera um token aleatorio e salva no usuario
        $token = bin2hex(random_bytes(32));
        $usuarioDAO->salvarToken($usuario['id'], $token);

        $this->retornar([
            'status' => 200,
            'message' => 'Login realizado com sucesso',
            'data' => [
                'token' => $token,
                'nome' => $usuario['nome'],
                'advogado' => $usuario['advogado_nome'],
                'oab' => $usuario['oab'],
            ],
        ]);
    }

    public function cadastrar(\Base $f3, array $params)
    {
        $data = json_decode($f3->get('BODY'), true);

        $nome = trim($data['nome'] ?? '');
        $email = trim($data['email'] ?? '');
        $senha = $data['senha'] ?? '';
        $oab = trim($data['oab'] ?? '');

        if ($nome == '' || $email == '' || $senha == '' || $oab == '') {
            $this->retornar(['status' => 400, 'message' => 'Preencha todos os campos'], 400);
            return;
        }

        if (strlen($senha) < 6) {
            $this->retornar(['status' => 400, 'message' => 'A senha precisa ter pelo menos 6 caracteres'], 400);
            return;
        }

        $usuarioDAO = new UsuarioDAO();

        if ($usuarioDAO->emailExiste($email)) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um usuário com esse e-mail'], 400);
            return;
        }

        if ($usuarioDAO->oabExiste($oab)) {
            $this->retornar(['status' => 400, 'message' => 'Já existe um advogado com essa OAB'], 400);
            return;
        }

        $usuarioDAO->cadastrar($nome, $email, $senha, $oab);

        $this->retornar([
            'status' => 200,
            'message' => 'Cadastro realizado com sucesso! Agora faça o login.',
        ]);
    }

    public function logout(\Base $f3, array $params)
    {
        $token = $this->pegarToken();

        $usuarioDAO = new UsuarioDAO();
        $usuario = $token ? $usuarioDAO->buscarPorToken($token) : false;

        if ($usuario) {
            $usuarioDAO->salvarToken($usuario['id'], null);
        }

        $this->retornar([
            'status' => 200,
            'message' => 'Logout realizado com sucesso',
        ]);
    }
}

?>
