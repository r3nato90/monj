<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$data = $pdo->query("
SELECT gateway, SUM(amount) total, COUNT(*) qtd
FROM gateway_sales
WHERE status='paid'
GROUP BY gateway
")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1 class="page-title">Vendas por Gateway</h1>

<div class="kpi-grid">
<?php foreach($data as $g): ?>
<div class="kpi">
<strong><?=strtoupper($g['gateway'])?></strong><br>
R$ <?=number_format($g['total'],2,',','.')?><br>
<small><?=$g['qtd']?> vendas</small>
</div>
<?php endforeach ?>
</div>
<?php require '_layout_bottom.php'; ?>
