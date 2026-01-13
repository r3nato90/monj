<?php
require 'auth.php';
require '../config/database.php';

$logs = $pdo->query("
SELECT gateway, success, latency_ms, created_at
FROM gateway_sla
ORDER BY created_at DESC
LIMIT 500
")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require '_layout_top.php'; ?>
<h1 class="page-title">Logs por Gateway</h1>
<table class="table">
<tr>
<th>Gateway</th><th>Status</th><th>Latência (ms)</th><th>Data</th>
</tr>
<?php foreach($logs as $l): ?>
<tr>
<td><?=$l['gateway']?></td>
<td>
<span class="badge <?=$l['success']?'ok':'fail'?>">
<?=$l['success']?'SUCESSO':'FALHA'?>
</span>
</td>
<td><?=$l['latency_ms']?></td>
<td><?=$l['created_at']?></td>
</tr>
<?php endforeach ?>
</table>
<?php require '_layout_bottom.php'; ?>
