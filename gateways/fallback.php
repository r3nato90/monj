<?php
function create_pix_with_fallback($amount,$order,$cb){
 global $pdo;
 $gws=$pdo->query("SELECT * FROM payment_gateways WHERE active=1 ORDER BY id")->fetchAll();
 foreach($gws as $g){
  try{
   if($g['code']=='wishpag'){require 'wishpag/pix.php';$r=wishpag_pix($amount,$order,$cb);}
   if($g['code']=='bspay'){require 'bspay/pix.php';$r=bspay_pix($amount,$order,$cb);}
   if($g['code']=='versell'){require 'versell/pix.php';$r=versell_pix($amount,$order,$cb);}
   if(!empty($r['qrcode']||$r['pix'])) return $r;
  }catch(Throwable $e){}
 }
 throw new Exception('Todos os gateways falharam');
}
?>