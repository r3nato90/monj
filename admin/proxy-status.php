<?php
require 'auth.php';
require '../config/database.php';
$proxies=$pdo->query("SELECT * FROM proxy_cache ORDER BY latency_ms")->fetchAll();
?>
<h2>Status dos Proxies</h2>
<table border=1>
<tr><th>Proxy</th><th>Latência(ms)</th><th>Falhas</th><th>Último Check</th></tr>
<?php foreach($proxies as $p): ?>
<tr>
<td><?=$p['proxy']?></td>
<td><?=$p['latency_ms']?></td>
<td><?=$p['failures']?></td>
<td><?=$p['last_check']?></td>
</tr>
<?php endforeach ?>
</table>