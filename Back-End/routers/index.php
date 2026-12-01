<?php

$f3 = \Base::instance();

// se acontecer algum erro, devolve em JSON
$f3->set('ONERROR', function ($f3) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $f3->get('ERROR.code'),
        'message' => $f3->get('ERROR.text'),
    ], JSON_UNESCAPED_UNICODE);
});

// login e cadastro (nao precisam de token)
$f3->route('POST /login', 'APP\controllers\LoginController->login');
$f3->route('POST /cadastro', 'APP\controllers\LoginController->cadastrar');
$f3->route('POST /logout', 'APP\controllers\LoginController->logout');

// clientes
$f3->route('GET /clientes', 'APP\controllers\ClienteController->listar');
$f3->route('POST /clientes', 'APP\controllers\ClienteController->inserir');
$f3->route('PUT /clientes/@id', 'APP\controllers\ClienteController->alterar');
$f3->route('DELETE /clientes/@id', 'APP\controllers\ClienteController->deletar');

// advogados
$f3->route('GET /advogados', 'APP\controllers\AdvogadoController->listar');
$f3->route('POST /advogados', 'APP\controllers\AdvogadoController->inserir');
$f3->route('PUT /advogados/@id', 'APP\controllers\AdvogadoController->alterar');
$f3->route('DELETE /advogados/@id', 'APP\controllers\AdvogadoController->deletar');

// processos
$f3->route('GET /processos', 'APP\controllers\ProcessoController->listar');
$f3->route('POST /processos', 'APP\controllers\ProcessoController->inserir');
$f3->route('PUT /processos/@id', 'APP\controllers\ProcessoController->alterar');
$f3->route('DELETE /processos/@id', 'APP\controllers\ProcessoController->deletar');

// audiencias
$f3->route('GET /audiencias', 'APP\controllers\AudienciaController->listar');
$f3->route('POST /audiencias', 'APP\controllers\AudienciaController->inserir');
$f3->route('PUT /audiencias/@id', 'APP\controllers\AudienciaController->alterar');
$f3->route('DELETE /audiencias/@id', 'APP\controllers\AudienciaController->deletar');

$f3->run();

?>
