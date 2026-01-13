<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$alerts = $pdo->query("
SELECT * FROM tracking_logs
WHERE status='error'
ORDER BY created_at DESC
LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Alertas de Falha de Tracking</h1>
<div class="card">
<table class="table">
<tr><th>Data</th><th>Provedor</th><th>Evento</th><th>Erro</th></tr>
<?php foreach($alerts as $a): ?>
<tr>
<td><?=$a['created_at']?></td>
<td><?=$a['provider']?></td>
<td><?=$a['event_name']?></td>
<td><?=$a['error_message']?></td>
</tr>
<?php endforeach ?>
</table>
</div>
<?php require '_layout_bottom.php'; ?>
