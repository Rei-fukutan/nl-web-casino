<?php
    $_SESSION = array();
    session_destroy();

    if (isset($_COOKIE["PHPSESSID"])) {
    setcookie("PHPSESSID", '', time() - 1800, '/');
    }

    session_start();   
    
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $mcid = $_POST["mcid"];
    $value = $_POST["value"];
    $division = $_POST["division"];
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;
    $session = session_id();

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $never= htmlspecialchars($row['never']);
    }   

    if($division == "出金" && $never < $value) {

        $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', $session);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    elseif($division == "出金" && $never >= $value) {
        $never = $never - $value;

        $sql = "UPDATE t_user SET never = :never WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':never', $never);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

    $pdo->exec("INSERT INTO t_pay(ts,ip,mcid,value,division,session) VALUES ('$ts','$ip','$mcid','$value','$division','$session')");

    $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':session', $session);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $url = 'pay_completion.php?session='.$session;

    header('Location: '.$url);
?>
