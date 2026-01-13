<?php
function firewall_check(){
 global $pdo;
 $ip=$_SERVER['REMOTE_ADDR'];
 $block=$pdo->prepare("SELECT * FROM ip_blocks WHERE ip=? AND blocked_until>NOW()");
 $block->execute([$ip]);
 if($block->fetch()){
  die('IP BLOQUEADO TEMPORARIAMENTE');
 }
 $stmt=$pdo->prepare("INSERT INTO ip_blocks (ip,attempts) VALUES (?,1)
 ON DUPLICATE KEY UPDATE attempts=attempts+1");
 $stmt->execute([$ip]);

 $check=$pdo->prepare("SELECT attempts FROM ip_blocks WHERE ip=?");
 $check->execute([$ip]);
 $att=$check->fetchColumn();

 if($att>=10){
  $pdo->prepare("UPDATE ip_blocks SET blocked_until=DATE_ADD(NOW(),INTERVAL 6 HOUR) WHERE ip=?")
  ->execute([$ip]);
  die('IP BLOQUEADO POR SEGURANÇA');
 }
}
?>