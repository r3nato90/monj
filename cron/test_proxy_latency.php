<?php
require '../config/database.php';
require '../proxy/proxy_manager.php';
$proxies=file('../proxy/proxies.txt',FILE_IGNORE_NEW_LINES);
foreach($proxies as $p){
 $start=microtime(true);
 $ch=curl_init('https://google.com');
 curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_PROXY=>$p,CURLOPT_TIMEOUT=>5]);
 curl_exec($ch);
 if(!curl_errno($ch)){
  $lat=(microtime(true)-$start)*1000;
  update_proxy($p,$lat,true);
 }else{
  update_proxy($p,0,false);
 }
 curl_close($ch);
}
?>