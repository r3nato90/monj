<?php
require 'auth.php';
require '../config/database.php';
require '../config/logger.php';

if($_POST){
 $hash=hash('sha256',$_POST['password']);
 $pdo->prepare("UPDATE admin_users SET password_hash=? WHERE id=?")
     ->execute([$hash,$_SESSION['admin_id']]);
 system_log('admin_password_change','Senha alterada','SECURITY');
 $ok=true;
}
?>
<?php require '_layout_top.php'; ?>
<div class="card">
<h2>Alterar Senha</h2>
<form method="post">
<input type="password" name="password" placeholder="Nova senha" required>
<button>Salvar</button>
<?php if(!empty($ok)) echo "<span class='badge ok'>Senha alterada</span>"; ?>
</form>
</div>
<?php require '_layout_bottom.php'; ?>
