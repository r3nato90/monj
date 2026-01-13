<?php
function logGatewaySLA(PDO $pdo, string $gateway, bool $success, int $latency){
    $pdo->prepare("INSERT INTO gateway_sla (gateway,success,latency_ms)
        VALUES (?,?,?)")->execute([$gateway,$success?1:0,$latency]);
}

function logGatewayFailure(PDO $pdo, string $gateway, string $error){
    logGatewaySLA($pdo, $gateway, false, 0);
}
?>