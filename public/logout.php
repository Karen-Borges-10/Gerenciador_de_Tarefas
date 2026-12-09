<?php
    
    require_once __DIR__ . '/../config/app.php';

    //Encerra a sessão do usuário e remove os dados de autenticação.
    encerrar_sessao_usuario();

    //Redireciona o usuário para a página de login.
    header('Location: login.html');
    
    exit;
?>