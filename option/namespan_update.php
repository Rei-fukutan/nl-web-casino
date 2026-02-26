<?php
include '../function/function.php';
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $mcid = $_POST["mcid"];
            $namespan = $_POST["namespan"];

            $session = sessionUpdate($mcid,$pdo);

            $sql = "UPDATE t_user SET name_span = :namespan WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':namespan', $namespan);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $url = '../mypage.php?session='.$session;

            header('Location: '.$url);
    ?>
