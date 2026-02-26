<?php

    $mcid = $_GET["mcid"];
    $cnt = $_GET["cnt"];


    $_SESSION = array();
    @session_destroy();

    if (isset($_COOKIE["PHPSESSID"])) {
    setcookie("PHPSESSID", '', time() - 1800, '/');
    }

    session_start();   
    
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $session = session_id();

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', "$mcid");
            $all->execute(); 

            while ($row = $all->fetch()) {
                $never= htmlspecialchars($row['never']);
            }   

            $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':session', $session);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $bet = $cnt*100000;

            if($never < $bet)
            {
                $url = 'shortage.php?session='.$session;
                header('Location: '.$url);
                exit;
            }

            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"] ;

            $value = $cnt*-100000;
            $never = $never + $value;

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $division = "宝くじ";
            $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division,session) VALUES ('$mcid','$value','$ts','$ip','$division','$session')");


            $sql = "UPDATE t_user SET never = :never WHERE mcid = :mcid";
                $all = $pdo->prepare($sql);
                $all->bindValue(':never', $never);
                $all->bindValue(':mcid', $mcid);
                $all->execute();

            for($i=0; $i < $cnt; $i++) {
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
                $pdo->exec("INSERT INTO t_lottery(mcid,ts,ip,session) VALUES ('$mcid','$ts','$ip','$session')");

            }

        $url = 'lottery_top.php?session='.$session;
        header('Location: '.$url);
?>