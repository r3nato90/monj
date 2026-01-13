<?php
require '../config/database.php';
require '../tracking/pixel_logger.php';
$payload=json_decode(file_get_contents('php://input'),true);
log_pixel($payload['event_name']??'unknown',$payload);
http_response_code(200);
echo 'OK';
