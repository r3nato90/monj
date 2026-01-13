<?php
function consultarCPF($cpf) {
    global $pdo;
    $cpf = preg_replace('/\D/', '', $cpf);
    if (strlen($cpf) !== 11) {
        throw new Exception('CPF inválido');
    }
    $cfg = $pdo->query("SELECT api_url, api_key FROM api_cpf_config WHERE ativo=1 LIMIT 1")
               ->fetch(PDO::FETCH_ASSOC);
    if (!$cfg) throw new Exception('API não configurada');
    $payload = json_encode(['cpf'=>$cpf]);
    $ch = curl_init($cfg['api_url']);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer '.$cfg['api_key'],
            'Content-Type: application/json'
        ]
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200) throw new Exception('Erro API CPF');
    return json_decode($res, true);
}