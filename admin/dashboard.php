<?php
require 'auth.php';
require '../config/database.php';

$stats = $pdo->query("
SELECT gateway, COUNT(*) total, SUM(success) success
FROM gateway_sla
GROUP BY gateway
")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require '_layout_top.php'; ?>
<h1 class="page-title">Dashboard Geral</h1>

<canvas id="slaChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const data = {
 labels: <?=json_encode(array_column($stats,'gateway'))?>,
 datasets: [{
  label: 'Taxa de Sucesso',
  data: <?=json_encode(array_map(fn($s)=>round(($s['success']/$s['total'])*100,2),$stats))?>,
 }]
};
new Chart(document.getElementById('slaChart'),{
 type:'bar',
 data:data,
 options:{scales:{y:{beginAtZero:true,max:100}}}
});
</script>

<?php require '_layout_bottom.php'; ?>
