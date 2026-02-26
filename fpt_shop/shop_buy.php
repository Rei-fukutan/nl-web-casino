
<?php
include '../function/function.php';

try{
    $pdo = new PDO('sqlite:../user.db');
}catch(PDOException $e){
    die('DB Error');
}

$mcid= $_POST["mcid"];
$value= $_POST["value"];
$cnt= $_POST["cnt"];
$name= $_POST["name"];

$session = sessionUpdate($mcid,$pdo);
$fpt = fptSelect($mcid,$pdo);

if($fpt < ($value*$cnt*-1))
{
    $url = 'shortage.php?session='.$session;
    header('Location: '.$url);
    exit;
}
else if($fpt >= ($value*$cnt*-1))
{
    $value = $value*$cnt;
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;
    $division = "fpt";
    $pdo->exec("INSERT INTO t_buy(ts,ip,mcid,name,cnt,value,division,session) VALUES ('$ts','$ip','$mcid','$name','$cnt','$value','$division','$session')");

    fptUpdate($mcid,$value,$ts,$ip,$name,$session,$pdo);

    $url = 'buy_comp.php?session='.$session;
    header('Location: '.$url);
}
?>