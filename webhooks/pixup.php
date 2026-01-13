<?php
require '../config/database.php';
require '../lib/webhook_sync.php';

$payload = json_decode(file_get_contents('php://input'), true);

if(isset($payload['event']) && $payload['event']==='charge.paid'){
    $reference = $payload['data']['reference'] ?? null;
    if($reference){
        markGatewaySalePaid($pdo, $reference);
    }
}

http_response_code(200);
echo 'OK';
?>