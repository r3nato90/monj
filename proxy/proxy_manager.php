<?php
function get_proxy(){
 global $pdo;
 $stmt=$pdo->query("SELECT * FROM proxy_cache WHERE failures<3 ORDER BY latency_ms ASC LIMIT 1");
 return $stmt->fetch(PDO::FETCH_ASSOC);
}

function update_proxy($proxy,$latency,$success=true){
 global $pdo;
 if($success){
  $pdo->prepare("INSERT INTO proxy_cache (proxy,latency_ms,failures,last_check)
  VALUES (?,?,0,NOW()) ON DUPLICATE KEY UPDATE latency_ms=?,last_check=NOW()")
  ->execute([$proxy,$latency,$latency]);
 }else{
  $pdo->prepare("UPDATE proxy_cache SET failures=failures+1,last_check=NOW() WHERE proxy=?")
  ->execute([$proxy]);
 }
}
?>