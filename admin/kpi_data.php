<?php
require '../config/database.php';
echo json_encode([
 'payments'=>$pdo->query("SELECT SUM(success) FROM gateway_metrics")->fetchColumn(),
 'fails'=>$pdo->query("SELECT SUM(fail) FROM gateway_metrics")->fetchColumn(),
 'proxies'=>$pdo->query("SELECT COUNT(*) FROM proxy_cache")->fetchColumn()
]);
