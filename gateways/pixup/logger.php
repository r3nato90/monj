<?php
function log_pixup($event, $payload=[]){
 global $pdo;
 $pdo->prepare("INSERT INTO pixup_logs (event,payload) VALUES (?,?)")
     ->execute([$event,json_encode($payload,JSON_UNESCAPED_UNICODE)]);
}
?>