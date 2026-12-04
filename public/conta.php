<?php

    require_once __DIR__ . '/../config/app.php';

    if(!usuario_autenticado()){
        http_response_code(401);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Você precisa estar na sua conta.'
        ]);
        exit;
    }

    $id_usuario = $_SESSION['usuario']['id'];

    $usuario = buscar_usuario_por_id($id_usuario);

    if(!$usuario){
        http_response_code(404);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Usuário não encontrado.'
        ]);
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'sucesso' => true,
        'usuario' => [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
            'usuario' => $usuario['usuario'],
            'data_nascimento' => $usuario['data_nascimento']
        ]
    ]);

    exit;

?>