<?php

function sendToUtmify(array $order) {
    global $pdo;

    $cfg = $pdo->query("SELECT * FROM utmify_config LIMIT 1")->fetch();

    $payload = json_encode($order);

    $ch = curl_init("https://api.utmify.com.br/api-credentials/orders");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-api-token: {$cfg['api_token']}"
        ]
    ]);

    $response = curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $log = $pdo->prepare("
        INSERT INTO utmify_logs (order_id, payload, response, http_code)
        VALUES (?, ?, ?, ?)
    ");
    $log->execute([
        $order['orderId'],
        $payload,
        $response,
        $http
    ]);

    return $http === 200 || $http === 201;
}
