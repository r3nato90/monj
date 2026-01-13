
<?php
// Exemplo de consumo do QR Code gerado
$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['qr_code'])) {
    echo '<img src="data:image/png;base64,' . $data['qr_code'] . '">';
}

if (!empty($data['copy_paste'])) {
    echo '<textarea readonly>' . htmlspecialchars($data['copy_paste']) . '</textarea>';
}
?>
