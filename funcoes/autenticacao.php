<?php
    //Carrega o arquivo que contém as funções responsáveis pela leitura e gravação dos arquivos JSON.
    require_once __DIR__ . '/arquivos.php';

    //Busca um usuario cadastrado pelo e-mail ou nome de usuário, sem diferenciar o formato da letras 
    function buscar_usuario_por_email_ou_usuario(string $identificador): ?array {
        
        $arquivo = dirname(__DIR__) . '/storage/usuarios.json';

        $usuarios = ler_registros($arquivo);

        foreach($usuarios as $usuario_cadastrado){
            
            if(strtolower($usuario_cadastrado['email']) === strtolower($identificador) ||
            strtolower($usuario_cadastrado['usuario']) === strtolower($identificador)){

                return $usuario_cadastrado;
            
            }

        }

        return null;

    }

    //regenera o identificador da sessão e armazena os dados do usuário na sessão.
    function iniciar_sessao_usuario(array $usuario): void {
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
        ];
    }

    //verifica se o usuário está autenticado na sessão atual.
    function usuario_autenticado(): bool {
        return isset($_SESSION['usuario']);
    }

    //verifica a autenticação e redireciona para a de login caso o usuário não está logado.
    function exigir_login(): void{
        if(!usuario_autenticado()){
            header('Location: login.html');
            exit;
        }

    }

    //Busca um usuário específico no arquivo JSON utilizando o ID.
    function buscar_usuario_por_id(string $id): ?array{

        $arquivo = dirname(__DIR__) . '/storage/usuarios.json';

        $usuarios = ler_registros($arquivo);

        foreach($usuarios as $usuario_cadastrado){
            
            if($usuario_cadastrado['id'] === $id){

                return $usuario_cadastrado;
            
            }

        }

        return null;

    }

    //Encerra a sessão do usuário, limpando os dados da sessão e destruindo o cookie de sessão. 
    function encerrar_sessao_usuario(): void{
        if(session_status() === PHP_SESSION_ACTIVE){
            $_SESSION = [];     
        
            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
            session_destroy();
        }
    }