<?php
require_once __DIR__ . '/consulta_cpf.php';
require_once __DIR__ . '/../includes/db.php';

$cpf = $_POST['cpf'] ?? '';

$result = consultaCPFHandler($cpf);

if (!$result['success']) {
    echo json_encode([
        'ok' => false,
        'message' => $result['error']
    ]);
    exit;
}

$dados = $result['data'];

/**
 * Persistência — manter compatível com sua tabela atual
 * Ajuste os índices conforme os campos retornados pela API
 */
$stmt = $pdo->prepare("
    INSERT INTO cpf_consultas
        (cpf, nome, nascimento, status, payload, created_at)
    VALUES
        (:cpf, :nome, :nascimento, :status, :payload, NOW())
");

$stmt->execute([
    ':cpf'        => $cpf,
    ':nome'       => $dados['nome']        ?? null,
    ':nascimento' => $dados['nascimento']  ?? null,
    ':status'     => $dados['situacao']    ?? null,
    ':payload'    => json_encode($dados, JSON_UNESCAPED_UNICODE)
]);

echo json_encode([
    'ok'   => true,
    'data' => $dados
]);
