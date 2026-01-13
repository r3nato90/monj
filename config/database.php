<?php
$host='localhost';
$db='saudbr';
$user='saudbr';
$pass='23rLTHDpTDGSWWZH';
$dsn="mysql:host=$host;dbname=$db;charset=utf8mb4";
$options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION];
$pdo=new PDO($dsn,$user,$pass,$options);
?>