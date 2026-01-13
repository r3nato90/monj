<?php
function system_log($action,$message,$level='INFO',$context=[]){
    global $pdo;
    try{
        $stmt=$pdo->prepare("INSERT INTO system_logs (level,action,message,context,ip_address,user_agent,file)
        VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            $level,$action,$message,
            json_encode($context,JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR']??null,
            $_SERVER['HTTP_USER_AGENT']??null,
            debug_backtrace()[0]['file']??null
        ]);
    }catch(Throwable $e){}
}
?>