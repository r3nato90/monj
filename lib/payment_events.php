<?php
require_once __DIR__.'/../tracking/utmfy.php';

function onPaymentApproved(PDO $pdo, array $order, array $customer, array $products, array $utms){
    $payload = [
      "orderId" => $order['id'],
      "platform" => "SaudeBrasil",
      "paymentMethod" => $order['method'],
      "status" => "paid",
      "createdAt" => $order['created_at'],
      "approvedDate" => date('Y-m-d H:i:s'),
      "customer" => $customer,
      "products" => $products,
      "trackingParameters" => $utms,
      "commission" => [
        "totalPriceInCents" => $order['amount_cents'],
        "gatewayFeeInCents" => $order['gateway_fee_cents'],
        "userCommissionInCents" => $order['amount_cents'] - $order['gateway_fee_cents']
      ]
    ];

    sendToUTMFY($pdo, $payload, $order['id'], 'paid');
}
?>