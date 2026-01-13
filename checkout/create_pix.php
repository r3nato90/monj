<?php
require __DIR__ . '/../config/database.php';

/*
  create_pix.php
  Geração de cobrança PIX
  Compatível com:
  - WishPag
  - PixUp
  - BsPay
  - Versell

  Usa EXCLUSIVAMENTE os campos configurados em /admin/gateways.php
*/

// Buscar gateway ativo
$gw = $pdo->query("
  SELECT code, config
  FROM payment_gateways
  WHERE active = 1
  LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

if (!$gw) {
  http_response_code(500);
  exit('Nenhum gateway ativo');
}

$config = json_decode($gw['config'], true);
if (!is_array($config)) {
  exit('Configuração inválida do gateway');
}

// Dados básicos do pedido
$amount  = (int) ($_POST['amount'] ?? 0);
$orderId = uniqid('order_');

if ($amount <= 0) {
  http_response_code(400);
  exit('Valor inválido');
}

switch ($gw['code']) {

  /* =========================
     PIXUP
  ========================= */
  case 'pixup':

    if (empty($config['bearer_token']) || empty($config['wallet_id'])) {
      exit('PixUp exige Bearer Token e Wallet ID');
    }

    $url = ($config['environment'] ?? 'production') === 'sandbox'
      ? 'https://sandbox.pixup.com.br/v1/pix'
      : 'https://api.pixup.com.br/v1/pix';

    $payload = [
      'amount'       => $amount,
      'external_id'  => $orderId,
      'wallet_id'    => $config['wallet_id']
    ];

    $headers = [
      'Authorization: Bearer ' . $config['bearer_token'],
      'Content-Type: application/json'
    ];
  break;

  /* =========================
     WISHPAG
  ========================= */
  case 'wishpag':

    if (empty($config['company_id']) || empty($config['secret_key'])) {
      exit('WishPag exige Company ID e Secret Key');
    }

    $url = 'https://api.wishpag.com.br/pix';

    $payload = [
      'company_id' => $config['company_id'],
      'amount'     => $amount,
      'reference'  => $orderId
    ];

    $headers = [
      'X-SECRET-KEY: ' . $config['secret_key'],
      'Content-Type: application/json'
    ];
  break;

  /* =========================
     BSPAY
  ========================= */
  case 'bspay':

    if (empty($config['client_id']) || empty($config['client_secret'])) {
      exit('BsPay exige Client ID e Client Secret');
    }

    $url = 'https://api.bspay.com.br/pix';

    $payload = [
      'value'        => $amount,
      'external_id'  => $orderId
    ];

    $headers = [
      'Client-ID: ' . $config['client_id'],
      'Client-Secret: ' . $config['client_secret'],
      'Content-Type: application/json'
    ];
  break;

  /* =========================
     VERSELL
  ========================= */
  case 'versell':

    if (empty($config['api_key']) || empty($config['api_secret'])) {
      exit('Versell exige API Key e API Secret');
    }

    $url = 'https://api.versell.com.br/pix';

    $payload = [
      'amount'    => $amount,
      'order_id'  => $orderId
    ];

    $headers = [
      'X-API-KEY: ' . $config['api_key'],
      'X-API-SECRET: ' . $config['api_secret'],
      'Content-Type: application/json'
    ];
  break;

  default:
    exit('Gateway não suportado');
}

/* =========================
   EXECUÇÃO
========================= */
$ch = curl_init($url);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST           => true,
  CURLOPT_HTTPHEADER     => $headers,
  CURLOPT_POSTFIELDS     => json_encode($payload),
]);

$response = curl_exec($ch);
$error    = curl_error($ch);
curl_close($ch);

if ($error) {
  http_response_code(500);
  exit($error);
}

echo $response;
