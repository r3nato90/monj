<?php
function logUtmfyEvent(PDO $pdo, string $event, array $payload, array $response, string $status, ?string $error=null){
    $stmt = $pdo->prepare("INSERT INTO tracking_logs (provider,event_name,payload,response,status,error_message,campaign)
                           VALUES ('utmfy',?,?,?,?,?,?)");
    $stmt->execute([$event,json_encode($payload),json_encode($response),$status,$error,$payload['trackingParameters']['utm_campaign'] ?? null]);
}
?>