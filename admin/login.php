<?php
session_start();
require '../config/database.php';
require '../config/logger.php';

if($_POST){
 $hash=$pdo->query("SELECT password_hash FROM admin_auth WHERE id=1")->fetchColumn();
 if(hash('sha256',$_POST['password'])===$hash){
  $_SESSION['admin']=true;
  system_log('admin_login','Login efetuado','SECURITY');
  header('Location: index.php');exit;
 }
 system_log('admin_login_fail','Senha inválida','SECURITY');
 $error='Senha inválida';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login Admin</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="ui.css">
</head>
<body class="login">
<form method="post" class="card">
<h2>Acesso Administrativo</h2>
<input type="password" name="password" placeholder="Senha" required>
<button>Entrar</button>
<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
</form>
</body>
</html>