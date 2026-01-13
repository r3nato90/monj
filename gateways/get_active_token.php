<?php
function get_active_financial_token($service) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT token 
        FROM financial_tokens 
        WHERE service=? AND is_active=1 
        LIMIT 1
    ");
    $stmt->execute([$service]);
    return $stmt->fetchColumn();
}
?>