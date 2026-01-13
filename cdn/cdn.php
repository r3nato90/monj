<?php
function cdn_asset($file){
 $hash=md5_file($file);
 return "/cdn/$hash-".basename($file);
}
?>