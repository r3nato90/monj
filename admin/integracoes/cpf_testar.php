<?php
require_once __DIR__.'/../auth.php';
require_once __DIR__.'/../../includes/db.php';
require_once __DIR__.'/../../includes/CpfService.php';
$input = json_decode(file_get_contents('php://input'), true);
try {
    $dados = consultarCPF($input['cpf'] ?? '');
    echo json_encode(['success'=>true,'data'=>$dados]);
} catch(Exception $e) {
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}