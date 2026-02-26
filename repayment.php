<?php
    include 'function/function.php';
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:user.db');
    }catch(PDOException $e){
        die('DB Error');
    }


    $id= $_POST["id"];
    // $mcid= $_POST["mcid"];
    // $password= $_POST["password"];
    // $info= $_POST["info"];
    // $division= $_POST["division"];
    // $value= $_POST["value"];
    $session= $_POST["session"];

    $sql = "SELECT * FROM t_pay WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();

    while ($row = $all->fetch()) 
    {
        $mcid= htmlspecialchars($row['mcid']);
        $value= htmlspecialchars($row['value']);
        $ts= htmlspecialchars($row['ts']);
        $info= htmlspecialchars($row['info']);
        $division= htmlspecialchars($row['division']);
    }

    if($info != 3) {
        $url = 'already.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    elseif($info == 3) {
        $never = neverSelect($mcid,$pdo);
        if($never < $value){
            $url = 'shortage.php?session='.$session;
            header('Location: '.$url);
            exit;
        }
        else{
            $info = 1;
            $sql = "UPDATE t_pay SET info = :info WHERE id = :id";
            $all = $pdo->prepare($sql);
            $all->bindValue(':info', $info);
            $all->bindValue(':id', $id);
            $all->execute();

            $never = $never - $value;

            $sql = "UPDATE t_user SET never = :never WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':never', $never);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $url = 'mypage.php?session='.$session;

            header('Location: '.$url);
        }
    }   

?>