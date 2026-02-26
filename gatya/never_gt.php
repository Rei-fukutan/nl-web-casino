<?php
    include '../function/function.php';

    $mcid = $_POST["mcid"];
    $cnt = $_POST["cnt"];
    
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $never = neverSelect($mcid,$pdo);

    $session = sessionUpdate($mcid,$pdo);

    if($never < 1000000)
    {
        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $division = "ネバーガチャ";
    $info = "play";
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;

    neverUpdate($mcid,-1000000,$ts,$ip,$division,$info,$session,$pdo);

    $weight_list = [
        '50億N' => 1, //期待値5%
        '10億N' => 10, //期待値10%
        '3億N' => 100, //期待値30%
        '1億N' => 200, //期待値20%
        '1fpt' => 99689, //期待値15%
    ]; //計80%
        
    $result_number = random_int(1, array_sum($weight_list));
    
    $total_weight = 0;
    foreach ($weight_list as $name => $weight)
    {
        $total_weight += $weight;
        if ($result_number <= $total_weight)
        {
            $result = $name;
            break;
        }
    }

    $gatya = "ネバーガチャ";
    $pass = "never_gt_top.php";
    $info = $result;
    
    if ($result == "1fpt")
    {
        $span = "cold";
        fptUpdate($mcid,1,$ts,$ip,$gatya,$session,$pdo);

        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "1億N")
    {
        $span = "gold";
        neverUpdate($mcid,100000000,$ts,$ip,$division,$info,$session,$pdo);
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "3億N")
    {
        $span = "gold";
        neverUpdate($mcid,300000000,$ts,$ip,$division,$info,$session,$pdo);
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "10億N")
    {
        $span = "gaming";
        neverUpdate($mcid,1000000000,$ts,$ip,$division,$info,$session,$pdo);
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "50億N")
    {
        $span = "gaming";
        neverUpdate($mcid,5000000000,$ts,$ip,$division,$info,$session,$pdo);

        $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
        $all = $pdo->query($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
        while ($row = $all->fetch()) 
        {
            $trophy_700000= htmlspecialchars($row['trophy_700000']);
        }
        if($trophy_700000 == 0) {
            $change_trophy = 2;
            $sql = "UPDATE t_trophy SET trophy_700000 = :change_trophy WHERE mcid = :mcid";
    
            $all = $pdo->prepare($sql);
            $all->bindValue(':change_trophy', $change_trophy);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    
?>