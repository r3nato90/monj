<?php
require 'auth.php';
require '../config/database.php';

if($_POST){
 $pdo->prepare("UPDATE payment_gateways SET active=0")->execute();
 foreach($_POST['active'] ?? [] as $gw){
  $pdo->prepare("UPDATE payment_gateways SET active=1 WHERE code=?")->execute([$gw]);
 }
}

$gws=$pdo->query("SELECT * FROM payment_gateways")->fetchAll();
?>
<h2>Gateways de Pagamento (PIX)</h2>
<form method="post">
<?php foreach($gws as $g): ?>
<label>
<input type="checkbox" name="active[]" value="<?=$g['code']?>" <?=$g['active']?'checked':''?>>
<?=$g['name']?>
</label><br>
<?php endforeach ?>
<button>Salvar</button>
</form>