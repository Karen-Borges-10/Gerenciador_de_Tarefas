<?php
    
    require_once __DIR__ . '/../config/app.php';

    header('Content-Type: application/json; charset=utf-8');

    exigir_login();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Método não permitido.'
        ]);

        exit;
    }

    $novoTema = tema_atual() === 'claro' ? 'escuro' : 'claro';

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    setcookie('tema', $novoTema, [
        'expires' => time() + (30 * 86400),
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    echo json_encode([
        'sucesso' => true,
        'tema' => $novoTema
    ]);

    exit;

?>