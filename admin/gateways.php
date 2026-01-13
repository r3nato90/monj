<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];

/* =========================
   TOGGLE GATEWAY ATIVO
========================= */
if (isset($_POST['toggle_gateway'])) {
    $code = $_POST['toggle_gateway'];
    $pdo->exec("UPDATE payment_gateways SET active = 0");
    $stmt = $pdo->prepare("UPDATE payment_gateways SET active = 1 WHERE code = ?");
    $stmt->execute([$code]);
    header("Location: gateways.php");
    exit;
}

/* =========================
   SALVAR CONFIGURAÇÃO
========================= */
if ($_POST && isset($_POST['code'])) {
    $code   = $_POST['code'];
    $config = $_POST['config'] ?? [];

    /* VALIDAÇÃO 1:1 COM DOCUMENTAÇÃO */
    if ($code === 'pixup' && (empty($config['wallet_id']) || empty($config['bearer_token']))) {
        die('PixUp exige Wallet ID e Bearer Token');
    }

    if ($code === 'bspay' && (empty($config['client_id']) || empty($config['client_secret']))) {
        die('BsPay exige Client ID e Client Secret');
    }

    if ($code === 'versell' && (empty($config['api_key']) || empty($config['api_secret']))) {
        die('Versell exige API Key e API Secret');
    }

    if ($code === 'wishpag' && (empty($config['company_id']) || empty($config['secret_key']))) {
        die('WishPag exige Company ID e Secret Key');
    }

    $stmt = $pdo->prepare("UPDATE payment_gateways SET config=? WHERE code=?");
    $stmt->execute([json_encode($config, JSON_UNESCAPED_UNICODE), $code]);

    header("Location: gateways.php");
    exit;
}

/* =========================
   LISTAGEM
========================= */
$gateways = $pdo->query("
    SELECT code, name, active, config
    FROM payment_gateways
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Gateways de Pagamento</h1>

<div class="kpi-grid">
<?php foreach ($gateways as $gw):
    $config = $gw['config'] ? json_decode($gw['config'], true) : [];
    $webhookUrl = $baseUrl . '/webhooks/' . $gw['code'] . '.php';
?>
<div class="card">

<h3><?= htmlspecialchars($gw['name']) ?></h3>

<p>Status:
  <?= $gw['active']
    ? '<span style="color:#22c55e">Ativo</span>'
    : '<span style="color:#ef4444">Inativo</span>' ?>
</p>

<form method="post" style="margin-bottom:10px">
  <input type="hidden" name="toggle_gateway" value="<?= $gw['code'] ?>">
  <button class="btn-primary">
    <?= $gw['active'] ? 'Desativar' : 'Ativar' ?>
  </button>
</form>

<p><strong>Webhook:</strong><br>
<code><?= htmlspecialchars($webhookUrl) ?></code>
</p>

<form method="post">
<input type="hidden" name="code" value="<?= $gw['code'] ?>">

<?php if ($gw['code'] === 'pixup'): ?>

  <input name="config[bearer_token]" placeholder="Bearer Token"
         value="<?= $config['bearer_token'] ?? '' ?>">

  <input name="config[wallet_id]" placeholder="Wallet ID"
         value="<?= $config['wallet_id'] ?? '' ?>">

  <select name="config[environment]">
    <option value="production">Produção</option>
    <option value="sandbox"
      <?= ($config['environment'] ?? '') === 'sandbox' ? 'selected' : '' ?>>
      Sandbox
    </option>
  </select>

<?php elseif ($gw['code'] === 'bspay'): ?>

  <input name="config[client_id]" placeholder="Client ID"
         value="<?= $config['client_id'] ?? '' ?>">

  <input name="config[client_secret]" placeholder="Client Secret"
         value="<?= $config['client_secret'] ?? '' ?>">

<?php elseif ($gw['code'] === 'versell'): ?>

  <input name="config[api_key]" placeholder="API Key"
         value="<?= $config['api_key'] ?? '' ?>">

  <input name="config[api_secret]" placeholder="API Secret"
         value="<?= $config['api_secret'] ?? '' ?>">

<?php elseif ($gw['code'] === 'wishpag'): ?>

  <input name="config[company_id]" placeholder="Company ID"
         value="<?= $config['company_id'] ?? '' ?>">

  <input name="config[secret_key]" placeholder="Secret Key"
         value="<?= $config['secret_key'] ?? '' ?>">

<?php endif; ?>

<button class="btn-primary">Salvar Configurações</button>
</form>

</div>
<?php endforeach; ?>
</div>

<?php require '_layout_bottom.php'; ?>
