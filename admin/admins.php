<?php
require 'auth.php';
require '../config/database.php';
if($_POST){
 $pdo->prepare("INSERT INTO admin_users (name,password_hash) VALUES (?,?)")
     ->execute([$_POST['name'],hash('sha256',$_POST['password'])]);
}
$admins=$pdo->query("SELECT * FROM admin_users")->fetchAll();
?>
<?php require '_layout_top.php'; ?>
<div class="breadcrumbs">Admin / Usuários</div>
<div class="card">
<h2>Novo Admin</h2>
<form method="post">
<input name="name" placeholder="Nome" required>
<input type="password" name="password" placeholder="Senha" required>
<button>Criar</button>
</form>
</div>
<div class="card">
<h2>Administradores</h2>
<?php foreach($admins as $a): ?>
<p><?=$a['name']?> <span class="badge ok">Ativo</span></p>
<?php endforeach ?>
</div>
<?php require '_layout_bottom.php'; ?>
