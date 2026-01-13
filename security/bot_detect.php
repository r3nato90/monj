<?php
function bot_detect(){
 $ua=$_SERVER['HTTP_USER_AGENT']??'';
 if(preg_match('/bot|crawl|spider/i',$ua)){
  system_log('bot_detect','Bot detectado','SECURITY',['ua'=>$ua]);
 }
}
?>