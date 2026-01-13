<?php
require 'auth.php';
require '../config/database.php';
$data = $pdo->query("
SELECT gateway,
COUNT(*) total,
SUM(success) success,
AVG(latency_ms) latency
FROM gateway_sla
GROUP BY gateway
")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require '_layout_top.php'; ?>
<h1>SLA por Gateway</h1>
<table class="table">
<tr><th>Gateway</th><th>Taxa Sucesso</th><th>Latência Média (ms)</th></tr>
<?php foreach($data as $d): ?>
<tr>
<td><?=$d['gateway']?></td>
<td><?=round(($d['success']/$d['total'])*100,2)?>%</td>
<td><?=round($d['latency'])?></td>
</tr>
<?php endforeach ?>
</table>
<?php require '_layout_bottom.php'; ?>
