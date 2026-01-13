<?php
require 'auth.php';
require '../config/database.php';
$hist=$pdo->query("SELECT * FROM token_history ORDER BY id DESC")->fetchAll();
?>
<?php require '_layout_top.php'; ?>
<div class="breadcrumbs">Financeiro / Histórico de Tokens</div>
<div class="card">
<table width="100%">
<tr><th>Serviço</th><th>Data</th><th>Admin</th></tr>
<?php foreach($hist as $h): ?>
<tr>
<td><?=$h['service']?></td>
<td><?=$h['created_at']?></td>
<td><?=$h['changed_by']?></td>
</tr>
<?php endforeach ?>
</table>
</div>
<?php require '_layout_bottom.php'; ?>
