<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$logs = $pdo->query("SELECT * FROM tracking_logs ORDER BY created_at DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Logs de Tracking</h1>
<div class="card">
<table class="table">
<tr><th>Data</th><th>Provedor</th><th>Evento</th><th>Status</th><th>Campanha</th></tr>
<?php foreach($logs as $l): ?>
<tr>
<td><?=$l['created_at']?></td>
<td><?=$l['provider']?></td>
<td><?=$l['event_name']?></td>
<td style="color:<?=$l['status']=='success'?'#22c55e':'#ef4444'?>"><?=$l['status']?></td>
<td><?=$l['campaign']?></td>
</tr>
<?php endforeach ?>
</table>
</div>
<?php require '_layout_bottom.php'; ?>
