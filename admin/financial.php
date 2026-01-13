<?php
require 'auth.php';
require '../config/database.php';
require '../config/logger.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
 $pdo->exec("TRUNCATE pixels");
 foreach($_POST['pixels'] as $p){
   $pdo->prepare("INSERT INTO pixels (provider,pixel_id,access_token)
   VALUES (?,?,?)")->execute([$p['provider'],$p['pixel_id'],$p['access_token']]);
 }
}

$pixels=$pdo->query("SELECT * FROM pixels")->fetchAll();
?>
<?php require '_layout_top.php'; ?>
<div class="breadcrumbs">Pixels & Tracking</div>
<div class="card">
<h2>Meta (Facebook) Pixel</h2>
<form method="post">
<input type="hidden" name="pixels[0][provider]" value="META">
<label>Pixel ID</label>
<input name="pixels[0][pixel_id]" value="<?=$pixels[0]['pixel_id']??''?>">
<label>Access Token</label>
<input name="pixels[0][access_token]" value="<?=$pixels[0]['access_token']??''?>">

<h2>UTMFY</h2>
<input type="hidden" name="pixels[1][provider]" value="UTMFY">
<label>UTMFY Token</label>
<input name="pixels[1][access_token]" value="<?=$pixels[1]['access_token']??''?>">

<button>Salvar Pixels</button>
</form>
</div>
<?php require '_layout_bottom.php'; ?>
