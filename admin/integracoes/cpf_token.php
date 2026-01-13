
<?php
require '../auth.php';
require '../../config/database.php';
require '../_layout_top.php';
require '../../includes/cpf_api_client.php';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save'])) {
    $pdo->exec("DELETE FROM api_cpf_config");
    $stmt=$pdo->prepare("INSERT INTO api_cpf_config (provider, api_url, api_key, ativo) VALUES ('hubdev',?,?,1)");
    $stmt->execute([$_POST['api_url'], $_POST['api_key']]);
    $pdo->prepare("REPLACE INTO settings (`key`,`value`) VALUES ('cpf_http_method',?)")->execute([$_POST['http_method']]);
    $msg='Configuração salva';
}

$cfg = $pdo->query("SELECT * FROM api_cpf_config ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$method = $pdo->query("SELECT value FROM settings WHERE `key`='cpf_http_method'")->fetchColumn() ?: 'POST';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['test'])) {
    [$code,$resp,$err] = callCpfApi(
        ['api_url'=>$cfg['api_url'],'api_key'=>$cfg['api_key'],'http_method'=>$method],
        ['cpf'=>$_POST['cpf']]
    );
}
?>
<h1>API CPF – Teste Avançado</h1>
<?php if(!empty($msg)) echo "<div class='alert-success'>$msg</div>"; ?>
<form method="post" class="card">
<label>Endpoint</label><input name="api_url" value="<?=htmlspecialchars($cfg['api_url']??'')?>">
<label>Token</label><input name="api_key" value="<?=htmlspecialchars($cfg['api_key']??'')?>">
<label>Método</label>
<select name="http_method">
<option <?= $method==='POST'?'selected':'' ?>>POST</option>
<option <?= $method==='GET'?'selected':'' ?>>GET</option>
</select>
<button name="save" class="btn-primary">Salvar</button>
<hr>
<label>CPF para teste</label>
<input name="cpf" placeholder="00000000000">
<button name="test" class="btn-secondary">Testar API</button>
</form>
<?php if(isset($code)): ?>
<pre>HTTP <?=$code?>
<?=$resp?>
<?=$err?></pre>
<?php endif; ?>
<?php require '../_layout_bottom.php'; ?>
