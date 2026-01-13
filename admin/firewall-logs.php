<?php
require 'auth.php';
require '../config/database.php';
$logs=$pdo->query("SELECT * FROM system_logs WHERE level='SECURITY' ORDER BY id DESC")->fetchAll();
?>
<h2>Firewall / Segurança</h2>
<table border=1>
<tr><th>Data</th><th>Ação</th><th>Mensagem</th><th>IP</th></tr>
<?php foreach($logs as $l): ?>
<tr>
<td><?=$l['created_at']?></td>
<td><?=$l['action']?></td>
<td><?=$l['message']?></td>
<td><?=$l['ip_address']?></td>
</tr>
<?php endforeach ?>
</table>