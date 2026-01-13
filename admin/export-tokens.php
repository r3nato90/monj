<?php
require '../config/database.php';

header("Content-Type: text/plain");
header("Content-Disposition: attachment; filename=tokens.txt");

$tokens = $pdo->query("SELECT * FROM gateway_tokens WHERE is_active=1")->fetchAll();

foreach ($tokens as $t) {
    echo strtoupper($t['provider']) . " | {$t['token_name']} = {$t['token_value']}\n";
}
