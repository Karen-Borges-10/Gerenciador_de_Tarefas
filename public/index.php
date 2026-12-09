<?php
    require dirname(__DIR__) . '/config/app.php';

    header('Content-Type: application/json; charset=utf-8');

    //Retorna ao JavaScript se o usuário está autenticado e qual tema está ativo.
    echo json_encode([
        'sucesso' => true,
        'autenticado' => usuario_autenticado(),
        'tema' => tema_atual()
    ]);

    exit;

?>