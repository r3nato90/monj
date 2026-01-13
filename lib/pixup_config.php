<?php
function getPixUpConfig(PDO $pdo): array {
    $row = $pdo->query("SELECT config FROM payment_gateways WHERE code='pixup' AND active=1")
               ->fetch(PDO::FETCH_ASSOC);
    if(!$row){
        throw new Exception('PixUp não está ativo');
    }

    $cfg = json_decode($row['config'], true);
    $required = ['bearer_token','wallet_id','environment'];

    foreach($required as $r){
        if(empty($cfg[$r])){
            throw new Exception("Configuração PixUp inválida: {$r} ausente");
        }
    }

    return $cfg;
}
?>