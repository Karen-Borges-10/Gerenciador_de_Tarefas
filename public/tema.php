<?php
    
    require_once __DIR__ . '/../config/app.php';

    header('Content-Type: application/json; charset=utf-8');

    //Verifica se o usuário está autenticado antes de permitir a alteração do tema.
    exigir_login();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Método não permitido.'
        ]);

        exit;
    }

    //Alterna o tema atual entre claro e escuro.
    $novoTema = tema_atual() === 'claro' ? 'escuro' : 'claro';

    //Verifica se a conexão utiliza HTTPS para configurar a segurança do cookie.
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    //// Salva a preferência de tema em um cookie com validade de 30 dias.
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