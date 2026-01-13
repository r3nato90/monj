<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/CpfService.php';

function consultaCPFHandler($cpf) {
    try {
        $dados = consultarCPF($cpf);
        return [
            'success' => true,
            'data'    => $dados
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'error'   => $e->getMessage()
        ];
    }
}
