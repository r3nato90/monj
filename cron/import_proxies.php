<?php
$list=file('https://raw.githubusercontent.com/TheSpeedX/PROXY-List/master/http.txt');
file_put_contents(__DIR__.'/../proxy/proxies.txt',implode('',array_unique($list)));
?>