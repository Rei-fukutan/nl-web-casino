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
    $division = "170武器ガチャ";
    $info = "play";
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;

    neverUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo);

    if($cnt == 1) {
        $weight_list = [
            'ゼアドープ+5' => 15,
            '花鳥風月Ⅱ+5' => 15,
            'デプト・スナイパー+5' => 15,
            'ドゥールドヴェイン+5' => 15,
            '1,000 fpt' => 40,
            'ハズレ' => 99900,
        ];
    }
    if($cnt == 10) {
        $weight_list = [
            'ゼアドープ+5' => 15,
            '花鳥風月Ⅱ+5' => 15,
            'デプト・スナイパー+5' => 15,
            'ドゥールドヴェイン+5' => 15,
            '1,000 fpt' => 40,
            'ハズレ' => 9900,
        ];
    }
    if($cnt == 100) {
        $weight_list = [
            'ゼアドープ+5' => 15,
            '花鳥風月Ⅱ+5' => 15,
            'デプト・スナイパー+5' => 15,
            'ドゥールドヴェイン+5' => 15,
            '1,000 fpt' => 40,
            'ハズレ' => 900,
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

    $gatya = "170武器ガチャ";
    $pass = "weapon_gt_top.php";
    $info = $result;
    
    if ($result == "ハズレ")
    {
        $span = "cold";

        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "ゼアドープ+5")
    {
        $span = "gold";

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->exec("INSERT INTO t_gatya_reward(ts,ip,mcid,name,cnt,division,session) VALUES ('$ts','$ip','$mcid','$result','1','$gatya','$session')");
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "花鳥風月Ⅱ+5")
    {
        $span = "gold";

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->exec("INSERT INTO t_gatya_reward(ts,ip,mcid,name,cnt,division,session) VALUES ('$ts','$ip','$mcid','$result','1','$gatya','$session')");
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "デプト・スナイパー+5")
    {
        $span = "gold";

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->exec("INSERT INTO t_gatya_reward(ts,ip,mcid,name,cnt,division,session) VALUES ('$ts','$ip','$mcid','$result','1','$gatya','$session')");
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "ドゥールドヴェイン+5")
    {
        $span = "gold";

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->exec("INSERT INTO t_gatya_reward(ts,ip,mcid,name,cnt,division,session) VALUES ('$ts','$ip','$mcid','$result','1','$gatya','$session')");
        
        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    if ($result == "1,000 fpt")
    {
        $span = "gold";
        fptUpdate($mcid,1000,$ts,$ip,$gatya,$session,$pdo);

        $url = 'reward_result.php?session='.$session.'&gatya='.$gatya.'&span='.$span.'&result='.$result.'&pass='.$pass;
        header('Location: '.$url);
    }
    
?>