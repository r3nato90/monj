<?php
require '../config/database.php';

if ($_POST) {
    $stmt = $pdo->prepare("
        INSERT INTO gateway_tokens (provider, token_name, token_value)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([
        $_POST['provider'],
        $_POST['token_name'],
        $_POST['token_value']
    ]);
}

$tokens = $pdo->query("SELECT * FROM gateway_tokens ORDER BY id DESC")->fetchAll();
?>
<h2>Tokens do Gateway / UTMify</h2>

<form method="post">
    <select name="provider" required>
        <option value="wishpag">WishPag</option>
        <option value="utmify">UTMify</option>
    </select>
    <input name="token_name" placeholder="Nome do Token" required>
    <textarea name="token_value" placeholder="Token / Chave" required></textarea>
    <button>Salvar</button>
</form>

<table border="1">
<tr>
    <th>ID</th><th>Provider</th><th>Nome</th><th>Status</th>
</tr>
<?php foreach ($tokens as $t): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= $t['provider'] ?></td>
    <td><?= htmlspecialchars($t['token_name']) ?></td>
    <td><?= $t['is_active'] ? 'Ativo' : 'Inativo' ?></td>
</tr>
<?php endforeach; ?>
</table>
