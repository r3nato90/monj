<?php
function sendToUTMFY(PDO $pdo, array $payload, string $orderId, string $status){
    $token = $pdo->query("SELECT api_token FROM tracking_utmfy WHERE active=1 ORDER BY id DESC LIMIT 1")->fetchColumn();
    if(!$token) return;

    $ch = curl_init("https://api.utmify.com.br/api-credentials/orders");
    curl_setopt_array($ch,[
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-api-token: $token"
        ],
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true
    ]);

    $response = curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $pdo->prepare("INSERT INTO utmfy_logs (order_id,status,request_payload,response_payload,http_code)
    VALUES (?,?,?,?,?)")->execute([
        $orderId,
        $status,
        json_encode($payload,JSON_UNESCAPED_UNICODE),
        $response,
        $http
    ]);
}
?>