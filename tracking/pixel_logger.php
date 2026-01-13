<?php
function log_pixel($event,$payload=[]){
 global $pdo;
 $pdo->prepare("INSERT INTO pixel_logs (platform,event_name,payload)
 VALUES (?,?,?)")->execute(['meta',$event,json_encode($payload)]);
}
?>