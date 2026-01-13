<?php
function versell_pix($amount,$orderId,$callback){
 $payload=[
  'amount'=>$amount,
  'external_id'=>$orderId,
  'callback_url'=>$callback,
  'method'=>'PIX'
 ];
 $ch=curl_init('https://api.versellpay.com/v1/pix');
 curl_setopt_array($ch,[
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_POST=>true,
  CURLOPT_POSTFIELDS=>json_encode($payload),
  CURLOPT_HTTPHEADER=>['Content-Type: application/json']
 ]);
 return json_decode(curl_exec($ch),true);
}
?>