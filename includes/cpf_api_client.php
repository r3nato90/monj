
<?php
function callCpfApi(array $cfg, array $payload) {
    $ch = curl_init($cfg['api_url']);
    $headers = [];
    if (!empty($cfg['api_key'])) {
        $headers[] = 'Authorization: Bearer ' . $cfg['api_key'];
    }
    $headers[] = 'Content-Type: application/json';

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($cfg['http_method'] ?? 'POST'),
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 20
    ]);

    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    return [$code, $response, $err];
}
