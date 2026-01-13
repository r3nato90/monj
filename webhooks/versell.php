<?php
require '../config/database.php';
require '../config/logger.php';
$payload=json_decode(file_get_contents('php://input'),true);
system_log('versell_webhook','Callback recebido','INFO',$payload);
http_response_code(200);
?>