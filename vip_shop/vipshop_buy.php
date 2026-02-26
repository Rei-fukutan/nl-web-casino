
<?php
include '../function/function.php';

try{
    $pdo = new PDO('sqlite:../user.db');
}catch(PDOException $e){
    die('DB Error');
}

$mcid= $_POST["mcid"];
$value= $_POST["value"];
$info= $_POST["info"];
$buy_content= $_POST["buy_content"];

$sql = "SELECT * FROM t_user WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $vippt= htmlspecialchars($row['vippt']); 
            $set_trophy= $row['set_trophy']; 
        }   

        $session = sessionUpdate($mcid,$pdo);

if($vippt < ($value*-1))
{
    $url = 'shortage.php?session='.$session;
    header('Location: '.$url);
    exit;
}
else
{
    $set = 1;

    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $division = "namespan";

    //VIPptUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo);

    $vippt = $vippt + $value;

    $sql = "UPDATE t_user SET vippt = :vippt WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':vippt', $vippt);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division,info,session) VALUES ('$mcid','$value','$ts','$ip','VIPpt','$info','$session')");
    

    if($buy_content === "namespan_00")
    {
        $sql = "UPDATE t_namespan SET namespan_00 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_01")
    {
        $sql = "UPDATE t_namespan SET namespan_01 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_02")
    {
        $sql = "UPDATE t_namespan SET namespan_02 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_03")
    {
        $sql = "UPDATE t_namespan SET namespan_03 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_04")
    {
        $sql = "UPDATE t_namespan SET namespan_04 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_05")
    {
        $sql = "UPDATE t_namespan SET namespan_05 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_06")
    {
        $sql = "UPDATE t_namespan SET namespan_06 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_07")
    {
        $sql = "UPDATE t_namespan SET namespan_07 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_08")
    {
        $sql = "UPDATE t_namespan SET namespan_08 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_09")
    {
        $sql = "UPDATE t_namespan SET namespan_09 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "namespan_10")
    {
        $sql = "UPDATE t_namespan SET namespan_10 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "trophy_900001")
    {
        $sql = "UPDATE t_trophy SET trophy_900001 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "trophy_900002")
    {
        $sql = "UPDATE t_trophy SET trophy_900002 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "trophy_900003")
    {
        $sql = "UPDATE t_trophy SET trophy_900003 = :set WHERE mcid = :mcid";
    }
    else if($buy_content === "re_cntmemory")
    {
        $sql = "UPDATE t_permission SET re_cntmemory = :set WHERE mcid = :mcid";
    }

    $all = $pdo->prepare($sql);
    $all->bindValue(':set', $set);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $url = 'buy_comp.php?session='.$session;
    header('Location: '.$url);
}
?>