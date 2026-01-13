<?php
function bspay_pix($amount,$orderId,$callback){
 $payload=[
  'amount'=>$amount,
  'reference'=>$orderId,
  'postbackUrl'=>$callback,
 ];
 $ch=curl_init('https://api.bspay.com.br/pix');
 curl_setopt_array($ch,[
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_POST=>true,
  CURLOPT_POSTFIELDS=>json_encode($payload),
  CURLOPT_HTTPHEADER=>['Content-Type: application/json']
 ]);
 return json_decode(curl_exec($ch),true);
}
?>