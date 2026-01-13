<?php
require 'auth.php';
require '../config/database.php';
$logs=$pdo->query("SELECT * FROM utmfy_logs ORDER BY id DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
require '_layout_top.php';
?>
<h1 class="page-title">Logs UTMFY</h1>
<table class="table">
<tr>
<th>Pedido</th><th>Status</th><th>HTTP</th><th>Data</th>
</tr>
<?php foreach($logs as $l): ?>
<tr>
<td><?=$l['order_id']?></td>
<td><?=$l['status']?></td>
<td><?=$l['http_code']?></td>
<td><?=$l['created_at']?></td>
</tr>
<?php endforeach ?>
</table>
<?php require '_layout_bottom.php'; ?>
