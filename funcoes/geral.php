<?php
    //Função que retorna o tema atual do sistema.
    function tema_atual(): string {
        return ($_COOKIE['tema'] ?? '') === 'escuro' ? 'escuro' : 'claro';
    }

    

?>