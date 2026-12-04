<?php
    require dirname(__DIR__) . '/config/app.php';

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'sucesso' => true,
        'autenticado' => usuario_autenticado(),
        'tema' => tema_atual()
    ]);

    exit;



?>