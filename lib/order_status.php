<?php
function updateOrderStatus(PDO $pdo, string $orderId, string $status, array $payload=[]){
    $pdo->prepare("UPDATE orders SET status=? WHERE order_id=?")
        ->execute([$status,$orderId]);

    $pdo->prepare("INSERT INTO financial_logs (order_id,status,payload) VALUES (?,?,?)")
        ->execute([$orderId,$status,json_encode($payload)]);
}
?>