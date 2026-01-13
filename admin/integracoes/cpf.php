<form method="post" id="formApiCpf">
    <label>Endpoint da API</label><br>
    <input type="text" name="api_url" id="api_url" style="width:100%"
           value="<?= htmlspecialchars($cfg['api_url'] ?? '') ?>"><br><br>

    <label>Token (Bearer)</label><br>
    <input type="text" name="api_key" id="api_key" style="width:100%"
           value="<?= htmlspecialchars($cfg['api_key'] ?? '') ?>"><br><br>

    <label>
        <input type="checkbox" name="ativo" <?= !empty($cfg['ativo']) ? 'checked' : '' ?>>
        Ativo
    </label><br><br>

    <button type="submit">Salvar Configuração</button>
</form>

<hr>

<h3>Testar Consulta de CPF</h3>

<input type="text" id="cpf_teste" placeholder="Digite um CPF para teste">
<button type="button" onclick="testarCPF()">Testar CPF</button>

<pre id="resultadoTeste" style="background:#111;color:#0f0;padding:10px;max-height:300px;overflow:auto"></pre>
