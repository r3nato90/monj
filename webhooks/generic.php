
<?php
require '../config/database.php';
require '../config/logger.php';
$payload = file_get_contents('php://input');
system_log('webhook','Webhook recebido','INFO',['payload'=>$payload]);
http_response_code(200);
echo 'OK';
