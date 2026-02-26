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
    $value = -1000000*$cnt;

    if($never < 1000000*$cnt)
    {
        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $division = "マナサプライヤーガチャ";
    $info = "play";
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;

    neverUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo);

    if($cnt == 1) {
        $weight_list = [
            'マナサプライヤーⅡ' => 1,
            'ハズレ' => 9999,
        ];
    }
    if($cnt == 10) {
        $weight_list = [
            'マナサプライヤーⅡ' => 1,
            'ハズレ' => 999,
        ];
    }
    if($cnt == 100) {
        $weight_list = [
            'マナサプライヤーⅡ' => 1,
            'ハズレ' => 99,
        ];
    }
        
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

    $gatya = "マナサプライヤーガチャ";
    $pass = "manasupplier_gt_top.php";
    $info = $result;
    
    if ($result == "ハズレ")
    {
        $span = "cold";

        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "マナサプライヤーⅡ")
    {
        $span = "gaming";

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->exec("INSERT INTO t_gatya_reward(ts,ip,mcid,name,cnt,division,session) VALUES ('$ts','$ip','$mcid','$result','1','$gatya','$session')");

        $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
        $all = $pdo->query($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
        while ($row = $all->fetch()) 
        {
            $trophy_700001= htmlspecialchars($row['trophy_700001']);
        }
        if($trophy_700001 == 0) {
            $change_trophy = 2;
            $sql = "UPDATE t_trophy SET trophy_700001 = :change_trophy WHERE mcid = :mcid";
    
            $all = $pdo->prepare($sql);
            $all->bindValue(':change_trophy', $change_trophy);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    
?>