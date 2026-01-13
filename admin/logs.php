<?php
require 'auth.php';
require '../config/database.php';
$logs=$pdo->query("SELECT * FROM system_logs ORDER BY id DESC LIMIT 300")->fetchAll();
?>
<?php require '_layout_top.php'; ?>
<div class="breadcrumbs">Admin / Logs</div>
<div class="card">
<?php foreach($logs as $l): ?>
<div class="log <?=$l['level']?>">
<strong><?=$l['level']?></strong> <?=$l['action']?> - <?=$l['message']?>
</div>
<?php endforeach ?>
</div>
<?php require '_layout_bottom.php'; ?>
