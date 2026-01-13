
<?php
function cpfApiMenuStatus(PDO $pdo): array {
    $cfg = $pdo->query("
        SELECT ativo
        FROM api_cpf_config
        ORDER BY id DESC
        LIMIT 1
    ")->fetch(PDO::FETCH_ASSOC);

    if ($cfg && (int)$cfg['ativo'] === 1) {
        return [
            'label' => 'CONFIGURADA',
            'color' => '#22c55e'
        ];
    }

    return [
        'label' => 'NÃO CONFIGURADA',
        'color' => '#ef4444'
    ];
}
