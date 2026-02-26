<?php  
    session_start();   

    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    if($_POST["password"] === $_POST["password_check"])
    {
    
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $ts = date("Y/m/d H:i:s");
        $ip = $_SERVER["REMOTE_ADDR"] ;
        $mcid = $_POST["mcid"];
        $password = $_POST["password"];
        $session = session_id();
        $pdo->exec("INSERT INTO t_user(ts,ip,mcid,password,session) VALUES ('$ts','$ip','$mcid','$password','$session')");
        $pdo->exec("INSERT INTO t_trophy(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_permission(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_slot(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_slot_t(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_slot_o(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_slot_v(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_roar(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_roar_t(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_roar_o(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_roar_v(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_namespan(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_curse(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_curse_t(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_curse_o(mcid) VALUES ('$mcid')");
        $pdo->exec("INSERT INTO t_curse_v(mcid) VALUES ('$mcid')");

           
        $url = 'mypage.php?session='.$session;
        header('Location: '.$url);
    }

    else
    {
        echo "パスワードが一致しません。<br>自動で画面が切り替わります。";

    ?>
        <meta http-equiv="refresh" content=" 5; url=form.php">
    <?php
    }
    ?>