<?php
require 'auth.php';
require '../config/database.php';

$data = $pdo->query("
SELECT gateway,
ROUND(SUM(success)/COUNT(*)*100,2) success_rate
FROM gateway_sla
GROUP BY gateway
")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require '_layout_top.php'; ?>
<h1 class="page-title">Saúde dos Gateways</h1>
<div class="grid">
<?php foreach($data as $g): 
$color = $g['success_rate'] > 90 ? 'green' : ($g['success_rate'] > 70 ? 'yellow' : 'red');
?>
<div class="card health <?=$color?>">
<h3><?=$g['gateway']?></h3>
<p><?=$g['success_rate']?>%</p>
</div>
<?php endforeach ?>
</div>
<?php require '_layout_bottom.php'; ?>
