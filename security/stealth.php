<?php
function stealth_headers(){
 header('X-Powered-By: CDN');
 header('Server: nginx');
 header('Referrer-Policy: no-referrer');
}
?>