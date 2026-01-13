<?php
require_once __DIR__.'/gateway.php';

function createPixWithFallback(PDO $pdo, array $order): array {
    $gateways = $pdo->query("SELECT * FROM payment_gateways ORDER BY priority ASC")->fetchAll(PDO::FETCH_ASSOC);
    $errors = [];

    foreach ($gateways as $gw) {
        if (!$gw['active']) continue;

        try {
            $gw['config'] = json_decode($gw['config'] ?? '{}', true);

            switch ($gw['code']) {
                case 'pixup':
                    require_once __DIR__.'/../gateways/pixup/create.php';
                    return pixupCreatePix($gw['config'], $order);

                case 'bspay':
                    require_once __DIR__.'/../gateways/bspay/create.php';
                    return bspayCreatePix($gw['config'], $order);

                case 'versell':
                    require_once __DIR__.'/../gateways/versell/create.php';
                    return versellCreatePix($gw['config'], $order);
            }
        } catch (Throwable $e) {
            $errors[] = [
                'gateway' => $gw['code'],
                'error' => $e->getMessage()
            ];
            logGatewayFailure($pdo, $gw['code'], $e->getMessage());
        }
    }

    throw new Exception('Todos os gateways falharam');
}
?>