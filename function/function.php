<?php

function sessionUpdate($mcid,$pdo) {
    @session_destroy();

    if (isset($_COOKIE["PHPSESSID"])) {
    setcookie("PHPSESSID", '', time() - 1800, '/');
    }

    session_start();   
    $session = session_id();

    $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':session', $session);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    return $session;
}

function neverSelect($mcid,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $never= htmlspecialchars($row['never']);
    }   

    return $never;
}

function caratSelect($mcid,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $carat= htmlspecialchars($row['carat']);
    }   

    return $carat;
}

function fptSelect($mcid,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $fpt= htmlspecialchars($row['fpt']);
    }   

    return $fpt;
}

function neverUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $never= htmlspecialchars($row['never']);
    }   

    $never = $never + $value;

    $sql = "UPDATE t_user SET never = :never WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':never', $never);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division,info,session) VALUES ('$mcid','$value','$ts','$ip','$division','$info','$session')");
}

function caratUpdate($mcid,$value,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $carat= htmlspecialchars($row['carat']);
    }   

    $carat = $carat + $value;

    $sql = "UPDATE t_user SET carat = :carat WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':carat', $carat);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function fptUpdate($mcid,$value,$ts,$ip,$info,$session,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $fpt= htmlspecialchars($row['fpt']);
    }   

    $fpt = $fpt + $value;

    $sql = "UPDATE t_user SET fpt = :fpt WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':fpt', $fpt);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division,info,session) VALUES ('$mcid','$value','$ts','$ip','fpt','$info','$session')");
}

function VIPptUpdate($mcid,$value,$ts,$ip,$info,$session,$pdo) {
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $vippt= htmlspecialchars($row['vippt']);
    }   

    $vippt = $vippt + $value;

    $sql = "UPDATE t_user SET vippt = :vippt WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':vippt', $vippt);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division,info,session) VALUES ('$mcid','$value','$ts','$ip','VIPpt','$info','$session')");
}

function getSetting($name,$pdo) {
    $sql = "SELECT * FROM t_setting WHERE name = '$name'";
    $all = $pdo->prepare($sql);
    $all->execute(); 
    while ($row = $all->fetch()) {
        $setting= htmlspecialchars($row['setting']);
    }   

    return $setting;
}

function trophyUpdate($mcid,$trophy,$condition,$value,$pdo){
    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
    $all = $pdo->query($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
    while ($row = $all->fetch()) 
    {
        $trophy_situation = htmlspecialchars($row["$trophy"]);
    }

    if($trophy_situation == $condition) {
        $sql = "UPDATE t_trophy SET $trophy = :value WHERE mcid = :mcid";

        $all = $pdo->prepare($sql);
        $all->bindValue(':value', $value);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        return $trophy." : ".$trophy_situation." -> ".$value;
    }
    else{
        return "Error";
    }
}

function permissionCheck($mcid,$permission,$pdo){
    $sql = "SELECT * FROM t_permission WHERE mcid = :mcid";
    $all = $pdo->query($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
    while ($row = $all->fetch()) 
    {
        $check_permission = htmlspecialchars($row["$permission"]);
    }

    return $check_permission;
}