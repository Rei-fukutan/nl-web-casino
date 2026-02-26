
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
$change_trophy= $_POST["change_trophy"];

$sql = "SELECT * FROM t_user WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $never= htmlspecialchars($row['never']); 
            $set_trophy= $row['set_trophy']; 
        }   

        $session = sessionUpdate($mcid,$pdo);

if($never < ($value*-1))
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
    $division = "Trophy";

    neverUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo);
    

    if($change_trophy === "trophy_100000")
    {
        $sql = "UPDATE t_trophy SET trophy_100000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_100001")
    {
        $sql = "UPDATE t_trophy SET trophy_100001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_100002")
    {
        $sql = "UPDATE t_trophy SET trophy_100002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_100003")
    {
        $sql = "UPDATE t_trophy SET trophy_100003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_200000")
    {
        $sql = "UPDATE t_trophy SET trophy_200000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_200001")
    {
        $sql = "UPDATE t_trophy SET trophy_200001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_200002")
    {
        $sql = "UPDATE t_trophy SET trophy_200002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_200003")
    {
        $sql = "UPDATE t_trophy SET trophy_200003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_300000")
    {
        $sql = "UPDATE t_trophy SET trophy_300000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_300001")
    {
        $sql = "UPDATE t_trophy SET trophy_300001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_300002")
    {
        $sql = "UPDATE t_trophy SET trophy_300002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_300003")
    {
        $sql = "UPDATE t_trophy SET trophy_300003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_400000")
    {
        $sql = "UPDATE t_trophy SET trophy_400000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_400001")
    {
        $sql = "UPDATE t_trophy SET trophy_400001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_400002")
    {
        $sql = "UPDATE t_trophy SET trophy_400002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_400003")
    {
        $sql = "UPDATE t_trophy SET trophy_400003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500000")
    {
        $sql = "UPDATE t_trophy SET trophy_500000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500001")
    {
        $sql = "UPDATE t_trophy SET trophy_500001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500002")
    {
        $sql = "UPDATE t_trophy SET trophy_500002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500003")
    {
        $sql = "UPDATE t_trophy SET trophy_500003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500004")
    {
        $sql = "UPDATE t_trophy SET trophy_500004 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500005")
    {
        $sql = "UPDATE t_trophy SET trophy_500005 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500006")
    {
        $sql = "UPDATE t_trophy SET trophy_500006 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500007")
    {
        $sql = "UPDATE t_trophy SET trophy_500007 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500008")
    {
        $sql = "UPDATE t_trophy SET trophy_500008 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_500009")
    {
        $sql = "UPDATE t_trophy SET trophy_500009 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_600000")
    {
        $sql = "UPDATE t_trophy SET trophy_600000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_600001")
    {
        $sql = "UPDATE t_trophy SET trophy_600001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_600002")
    {
        $sql = "UPDATE t_trophy SET trophy_600002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_600003")
    {
        $sql = "UPDATE t_trophy SET trophy_600003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_700000")
    {
        $sql = "UPDATE t_trophy SET trophy_700000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_700001")
    {
        $sql = "UPDATE t_trophy SET trophy_700001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_700002")
    {
        $sql = "UPDATE t_trophy SET trophy_700002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_700003")
    {
        $sql = "UPDATE t_trophy SET trophy_700003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_800000")
    {
        $sql = "UPDATE t_trophy SET trophy_800000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_800001")
    {
        $sql = "UPDATE t_trophy SET trophy_800001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_800002")
    {
        $sql = "UPDATE t_trophy SET trophy_800002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_800003")
    {
        $sql = "UPDATE t_trophy SET trophy_800003 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_900000")
    {
        $sql = "UPDATE t_trophy SET trophy_900000 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_900001")
    {
        $sql = "UPDATE t_trophy SET trophy_900001 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_900002")
    {
        $sql = "UPDATE t_trophy SET trophy_900002 = :set WHERE mcid = :mcid";
    }
    else if($change_trophy === "trophy_900003")
    {
        $sql = "UPDATE t_trophy SET trophy_900003 = :set WHERE mcid = :mcid";
    }

    $all = $pdo->prepare($sql);
    $all->bindValue(':set', $set);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $url = 'buy_comp.php?session='.$session;
    header('Location: '.$url);
}
?>