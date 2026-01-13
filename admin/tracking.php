<?php
require 'auth.php';
require '../config/database.php';
require '_layout_top.php';

$metaPixel = $pdo->query("SELECT value FROM settings WHERE `key`='meta_pixel_id'")->fetchColumn();
$utmfyToken = $pdo->query("SELECT value FROM settings WHERE `key`='utmfy_token'")->fetchColumn();

if($_POST){
    if(isset($_POST['meta_pixel'])){
        $pdo->prepare("REPLACE INTO settings (`key`,`value`) VALUES ('meta_pixel_id',?)")
            ->execute([trim($_POST['meta_pixel'])]);
    }
    if(isset($_POST['utmfy_token'])){
        $pdo->prepare("REPLACE INTO settings (`key`,`value`) VALUES ('utmfy_token',?)")
            ->execute([trim($_POST['utmfy_token'])]);
    }
    header('Location: tracking.php');
    exit;
}
?>
<h1>Tracking & Pixels</h1>

<div class="card">
<h3>Meta Pixel</h3>
<form method="post">
<input type="text" name="meta_pixel" placeholder="Pixel ID" value="<?=htmlspecialchars($metaPixel)?>">
<button class="btn-primary">Salvar</button>
</form>
</div>

<div class="card">
<h3>UTMFY</h3>
<form method="post">
<input type="text" name="utmfy_token" placeholder="UTMFY Token" value="<?=htmlspecialchars($utmfyToken)?>">
<button class="btn-primary">Salvar</button>
</form>
</div>
<?php require '_layout_bottom.php'; ?>
