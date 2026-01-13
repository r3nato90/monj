<?php
require 'auth.php';
require '../config/database.php';
$data=$pdo->query("SELECT latency_ms,failures FROM proxy_cache")->fetchAll();
?>
<canvas id="chart"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx=document.getElementById('chart');
new Chart(ctx,{type:'bar',data:{
 labels:<?=json_encode(range(1,count($data)))?>,
 datasets:[{label:'Latência',data:<?=json_encode(array_column($data,'latency_ms'))?>}]
}});
</script>