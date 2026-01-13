<?php
function markGatewaySalePaid(PDO $pdo, string $reference){
    $stmt = $pdo->prepare("UPDATE gateway_sales SET status='paid' WHERE reference=?");
    $stmt->execute([$reference]);
}
?>