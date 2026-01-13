<?php
require 'auth.php';
require '../config/database.php';

/* =========================
   STATUS API CPF (MENU / DASHBOARD)
========================= */
require_once '../includes/cpf_menu_status.php';
$statusCpf = cpfApiMenuStatus($pdo);

require '_layout_top.php';

/* =========================
   PROCESSA TOGGLE PROXY
========================= */
if (isset($_POST['toggle_proxy'])) {
    $val = $_POST['toggle_proxy'] === '1' ? '1' : '0';
    $pdo->prepare(
        "REPLACE INTO settings (`key`,`value`) VALUES ('proxy_enabled',?)"
    )->execute([$val]);
    header("Location: index.php");
    exit;
}

/* =========================
   KPIs GERAIS
========================= */
$totalSales = $pdo->query("
    SELECT COALESCE(SUM(amount),0)
    FROM gateway_sales
    WHERE status='paid'
")->fetchColumn();

$totalOrders = $pdo->query("
    SELECT COUNT(*)
    FROM gateway_sales
    WHERE status='paid'
")->fetchColumn();

$activeGateway = $pdo->query("
    SELECT code FROM payment_gateways
    WHERE active=1
    LIMIT 1
")->fetchColumn();

$proxyEnabled = $pdo->query("
    SELECT value FROM settings WHERE `key`='proxy_enabled'
")->fetchColumn();

/* =========================
   TRACKING STATUS
========================= */
$trackingFail = $pdo->query("
    SELECT COUNT(*) FROM tracking_logs
    WHERE status='error'
      AND created_at >= (NOW() - INTERVAL 30 MINUTE)
")->fetchColumn();

$trackingStatus = $trackingFail > 0 ? 'falhando' : 'ok';

/* =========================
   VENDAS POR GATEWAY
========================= */
$byGateway = $pdo->query("
    SELECT gateway, SUM(amount) total, COUNT(*) qtd
    FROM gateway_sales
    WHERE status='paid'
    GROUP BY gateway
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   ÚLTIMOS EVENTOS TRACKING
========================= */
$recentTracking = $pdo->query("
    SELECT provider, event_name, status, created_at
    FROM tracking_logs
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Dashboard</h1>

<!-- KPIs -->
<div class="kpi-grid">

  <div class="kpi">
    <strong>Vendas</strong><br>
    R$ <?=number_format($totalSales,2,',','.')?>
  </div>

  <div class="kpi">
    <strong>Pedidos</strong><br>
    <?=$totalOrders?>
  </div>

  <div class="kpi">
    <strong>Gateway Ativo</strong><br>
    <?= strtoupper($activeGateway ?: 'N/A') ?>
  </div>

  <div class="kpi">
    <strong>Proxy</strong><br>
    <?= $proxyEnabled==='1'
        ? '<span style="color:#22c55e">Ativo</span>'
        : '<span style="color:#ef4444">Inativo</span>' ?>
    <form method="post" style="margin-top:8px">
      <input type="hidden" name="toggle_proxy"
             value="<?= $proxyEnabled==='1'?'0':'1' ?>">
      <button class="btn-primary">
        <?= $proxyEnabled==='1'?'Desativar':'Ativar' ?>
      </button>
    </form>
  </div>

</div>

<!-- INTEGRAÇÕES -->
<li class="menu-divider">Integrações</li>

<li>
  <a href="/admin/integracoes/cpf_token.php">
    🔑 Token API CPF
  </a>
</li>

<li>
  <a href="#">
    📡 Status CPF:
    <span style="color: <?= $statusCpf['color'] ?>; font-weight:bold">
      <?= $statusCpf['label'] ?>
    </span>
  </a>
</li>

<!-- TRACKING -->
<h2 style="margin-top:32px">Tracking</h2>
<div class="kpi-grid">

  <div class="kpi">
    <strong>Status Geral</strong><br>
    <?= $trackingStatus === 'ok'
        ? '<span style="color:#22c55e">OK</span>'
        : '<span style="color:#ef4444">FALHANDO</span>' ?>
  </div>

</div>

<!-- VENDAS POR GATEWAY -->
<h2 style="margin-top:32px">Vendas por Gateway</h2>
<div class="kpi-grid">
<?php foreach ($byGateway as $g): ?>
  <div class="kpi">
    <strong><?=strtoupper($g['gateway'])?></strong><br>
    R$ <?=number_format($g['total'],2,',','.')?><br>
    <small><?=$g['qtd']?> vendas</small>
  </div>
<?php endforeach; ?>
</div>

<!-- ÚLTIMOS EVENTOS -->
<h2 style="margin-top:32px">Últimos Eventos de Tracking</h2>
<div class="card">
<table class="table">
<tr>
  <th>Provedor</th>
  <th>Evento</th>
  <th>Status</th>
  <th>Data</th>
</tr>
<?php foreach ($recentTracking as $e): ?>
<tr>
  <td><?=strtoupper($e['provider'])?></td>
  <td><?=$e['event_name']?></td>
  <td>
    <?= $e['status']=='success'
        ? '<span style="color:#22c55e">OK</span>'
        : '<span style="color:#ef4444">ERRO</span>' ?>
  </td>
  <td><?=$e['created_at']?></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php require '_layout_bottom.php'; ?>
