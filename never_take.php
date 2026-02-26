<?php
    include 'function/function.php'; 

    try{
        $pdo = new PDO('sqlite:user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $mcid = $_POST["mcid"];
    $partner = $_POST["partner"];
    $value = $_POST["value"];
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;
    $session = sessionUpdate($mcid,$pdo);

    $never = neverSelect($mcid,$pdo);

    if($never < $value) {
        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    elseif($never >= $value) {
        $count = 0;
        $mcid = $_POST["mcid"];
        $post_password = $_POST["password"]; 

        $sql = "SELECT COUNT(mcid = '$partner' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $count = $all->fetchColumn();

        if($count == 1) {
            neverUpdate($mcid,$value*-1,$ts,$ip,"送金",$partner,$session,$pdo);
            neverUpdate($partner,$value,$ts,$ip,"送金",$mcid,$session,$pdo);
        }
        else{
            $url = 'mcid_error.php?session='.$session;
            header('Location: '.$url);
            exit;
        }
    }

    $url = 'take_completion.php?session='.$session.'&mcid='.$mcid;

    header('Location: '.$url);
?>
