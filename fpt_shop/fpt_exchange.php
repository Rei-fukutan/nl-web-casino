<?php
include '../function/function.php';

try{
    $pdo = new PDO('sqlite:../user.db');
}catch(PDOException $e){
    die('DB Error');
}

$mcid= $_POST["mcid"];
$cnt= $_POST["cnt"];
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"] ;

$session = sessionUpdate($mcid,$pdo);

$fpt = $cnt * -1;
$value = 100000 * $cnt;

fptUpdate($mcid,$fpt,$ts,$ip,"FPT売却",$session,$pdo);
neverUpdate($mcid,$value,$ts,$ip,"FPT売却",$cnt,$session,$pdo);

$url = 'fpt_buy_comp.php?session='.$session;
header('Location: '.$url);
?>