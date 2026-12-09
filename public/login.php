<?php

    require_once __DIR__ . '/../config/app.php';

    header('Content-Type: application/json; charset=UTF-8');

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        http_response_code(405);
        
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Método não permitido'
        ]);
        exit;
    }

    //Recebe os dados enviados pelo JavaScript e converte o JSON em array.
    $dados = json_decode(file_get_contents('php://input'), true);

    if(!is_array($dados)){
        http_response_code(400);
        
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Dados inválidos'
        ]);
        exit;
    }

    $usuario = $dados['usuario'] ?? '';
    $senha = $dados['senha'] ?? '';

    if(!is_string($usuario) || !is_string($senha) ||
        trim($usuario) === '' || $senha === ''){
        http_response_code(400);
        
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'preencha todos os campos.'
        ]);
        exit;
    }

    $usuario = trim($usuario);

    //Busca o usuário cadastrado pelo nome de usuário ou pelo e-mail.
    $usuario_cadastrado = buscar_usuario_por_email_ou_usuario($usuario);

    if(!$usuario_cadastrado || !password_verify($senha, $usuario_cadastrado['senha'])){
        http_response_code(401);
        
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Usuario ou senha incorretos.'
        ]);
        exit;
    }

    //Inicia a sessão do usuário após a validação do login.
    iniciar_sessao_usuario($usuario_cadastrado);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Login realizado com sucesso.'
    ]);

    exit;
    
?>