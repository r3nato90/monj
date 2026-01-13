<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

if($_POST){
 if(isset($_POST['meta_pixel'])){
   $pdo->prepare("REPLACE INTO tracking_pixels (platform,pixel_id) VALUES ('meta',?)")
       ->execute([$_POST['meta_pixel']]);
 }
 if(isset($_POST['utmfy_token'])){
   $pdo->exec("DELETE FROM tracking_utmfy");
   $pdo->prepare("INSERT INTO tracking_utmfy (api_token,active) VALUES (?,1)")
       ->execute([$_POST['utmfy_token']]);
 }
}

$meta = $pdo->query("SELECT pixel_id FROM tracking_pixels WHERE platform='meta'")->fetchColumn();
$utmfy = $pdo->query("SELECT api_token FROM tracking_utmfy ORDER BY id DESC LIMIT 1")->fetchColumn();
?>

<h1 class="page-title">Pixels & Tracking</h1>

<form method="post">
<div class="card">
<h3>Meta (Facebook Pixel)</h3>
<label>Pixel ID</label>
<input name="meta_pixel" value="<?=$meta?>">
</div>

<div class="card">
<h3>UTMFY Tracking</h3>
<label>API Token (x-api-token)</label>
<input name="utmfy_token" value="<?=$utmfy?>">
<p class="help">Token usado para enviar eventos de venda para a UTMFY.</p>
</div>

<button class="btn-primary">Salvar Configurações</button>
</form>

<?php require '_layout_bottom.php'; ?>
