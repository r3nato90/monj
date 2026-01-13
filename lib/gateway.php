
<?php
function getActiveGateway(PDO $pdo): array {
    $gw = $pdo->query("SELECT * FROM payment_gateways WHERE active = 1 LIMIT 1")
              ->fetch(PDO::FETCH_ASSOC);

    if (!$gw) {
        throw new Exception('Nenhum gateway ativo');
    }

    $gw['config'] = json_decode($gw['config'] ?? '{}', true);
    if (!is_array($gw['config'])) {
        $gw['config'] = [];
    }
    return $gw;
}
?>
