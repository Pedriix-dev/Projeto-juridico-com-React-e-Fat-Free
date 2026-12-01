<?php

namespace APP\controllers;

use APP\DAO\UsuarioDAO;

// os outros controllers herdam desta classe
abstract class Controller
{
    // o Fat-Free chama o beforeroute() sozinho antes de qualquer rota do controller
    // aqui a gente confere se o token que veio na requisicao e valido
    public function beforeroute(\Base $f3)
    {
        $token = $this->pegarToken();

        $usuarioDAO = new UsuarioDAO();
        $usuario = $token ? $usuarioDAO->buscarPorToken($token) : false;

        if (!$usuario) {
            $this->retornar([
                'status' => 401,
                'message' => 'Acesso negado: token inválido ou não informado',
            ], 401);
            exit;
        }
    }

    // pega o token do cabecalho "Authorization: Bearer <token>"
    protected function pegarToken()
    {
        $cabecalho = '';

        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $cabecalho = $_SERVER['HTTP_AUTHORIZATION'];
        } else if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $cabecalho = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        } else if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                $cabecalho = $headers['Authorization'];
            }
        }

        return trim(str_replace('Bearer', '', $cabecalho));
    }

    // devolve a resposta em JSON
    protected function retornar($dados, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    }
}

?>
