<?php
include '../function/function.php';
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $id= $_POST["id"];

    $sql = "SELECT * FROM t_buy WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();

    while ($row = $all->fetch()) 
    {
        $mcid= htmlspecialchars($row['mcid']);
        $value= htmlspecialchars($row['value']);
        $info= htmlspecialchars($row['info']);
    }

    
    $session = sessionUpdate($mcid,$pdo);

    if($info != 0) {
        $url = 'already.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    elseif($info == 0) {
        $sql = "UPDATE t_buy SET info = 2 WHERE id = :id";
        $all = $pdo->prepare($sql);
        $all->bindValue(':id', $id);
        $all->execute();

        $value = $value * -1;

        $ts = date("Y/m/d H:i:s");
        $ip = $_SERVER["REMOTE_ADDR"] ;

        fptUpdate($mcid,$value,$ts,$ip,"SHOP CANCEL",$session,$pdo);

        $url = 'shop_top.php?session='.$session;

        header('Location: '.$url);
    }   

?>