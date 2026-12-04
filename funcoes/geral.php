<?php
    function tema_atual(): string {
        return ($_COOKIE['tema'] ?? '') === 'escuro' ? 'escuro' : 'claro';
    }

    

?>