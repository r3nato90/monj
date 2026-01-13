<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$data = $pdo->query("
SELECT campaign, COUNT(*) qtd
FROM tracking_logs
WHERE status='success'
GROUP BY campaign
")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Conversões por Campanha</h1>
<div class="kpi-grid">
<?php foreach($data as $c): ?>
<div class="kpi">
<strong><?=$c['campaign'] ?: 'Sem campanha'?></strong><br>
<?=$c['qtd']?> conversões
</div>
<?php endforeach ?>
</div>
<?php require '_layout_bottom.php'; ?>
