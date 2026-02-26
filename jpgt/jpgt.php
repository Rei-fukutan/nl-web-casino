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

    $sql = "SELECT * FROM t_jpgt";
        $all = $pdo->query($sql);

        $sum = 0;
        
        while ($row = $all->fetch()) 
        {
            $add_cnt= htmlspecialchars($row['cnt']);
            
            $sum += $add_cnt;
        }

        $never = neverSelect($mcid,$pdo);

            $session = sessionUpdate($mcid,$pdo);

            $bet = $cnt*100000;

            if($never < $bet)
            {
                $url = 'shortage.php?session='.$session;
                header('Location: '.$url);
                exit;
            }

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"] ;
            $pdo->exec("INSERT INTO t_jpgt(mcid,cnt,sum,ts,ip,session) VALUES ('$mcid','$cnt','$sum','$ts','$ip','$session')");


    if($cnt == 1){
        $weight_list = [
            'Lost' => 99990,
            'SJP' => 5,
            'LJP' => 5,
        ];
    }
    if($cnt == 10){
        $weight_list = [
            'Lost' => 9990,
            'SJP' => 5,
            'LJP' => 5,
        ];
    }
    if($cnt == 100){
        $weight_list = [
            'Lost' => 990,
            'SJP' => 5,
            'LJP' => 5,
        ];
    }
    if($cnt == 1000){
        $weight_list = [
            'Lost' => 90,
            'SJP' => 5,
            'LJP' => 5,
        ];
    }

    $value = $cnt*-100000;
    $never = $never + $value;

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $division = "JPGT";
    $info = "Lost";
    neverUpdate($mcid,$value,$ts,$ip,$division,$info,$session,$pdo);
        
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
    
    if ($result == "Lost")
    {
        $url = 'lost.php?session='.$session;
        header('Location: '.$url);
    }
    if ($result == "SJP")
    {
        $pay = 650000000 + ($sum * 10000);

        $info = "S JP";

        neverUpdate($mcid,$pay,$ts,$ip,$division,$info,$session,$pdo);
        fptUpdate($mcid,1000,$ts,$ip,$info,$session,$pdo);

        $sql = "DELETE FROM t_jpgt";
        $all = $pdo->query($sql);

        $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_jpgt";
        $all = $pdo->prepare($sql);
        $all->bindValue(':t_jpgt', "t_jpgt");
        $all->execute();

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

            $pdo->exec("INSERT INTO t_jphis(mcid,cnt,sum,jp,pay,ts,ip,session) VALUES ('$mcid','$cnt','$sum','$info','$pay','$ts','$ip','$session')");

                $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
                $all = $pdo->query($sql);
                $all->bindValue(':mcid', $mcid);
                $all->execute();


                while ($row = $all->fetch()) 
                {
                    $trophy_300000= htmlspecialchars($row['trophy_300000']);
                    $trophy_300002= htmlspecialchars($row['trophy_300002']);
                }

                if($trophy_300000 == 0) {
                    $change_trophy = 2;
                    $sql = "UPDATE t_trophy SET trophy_300000 = :change_trophy WHERE mcid = :mcid";

                    $all = $pdo->prepare($sql);
                    $all->bindValue(':change_trophy', $change_trophy);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                }

                if($trophy_300002 == 0 && $pay >= 1500000000) {
                    $change_trophy = 2;
                    $sql = "UPDATE t_trophy SET trophy_300002 = :change_trophy WHERE mcid = :mcid";

                    $all = $pdo->prepare($sql);
                    $all->bindValue(':change_trophy', $change_trophy);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                }
        
        $url = 'sjp.php?session='.$session.'&pay='.$pay;
        header('Location: '.$url);
        }
        if ($result == "LJP")
        {
        $pay = 250000000 + ($sum * 50000);

        $info = "L JP";

        neverUpdate($mcid,$pay,$ts,$ip,$division,$info,$session,$pdo);
        fptUpdate($mcid,1000,$ts,$ip,$info,$session,$pdo);

        $sql = "DELETE FROM t_jpgt";
        $all = $pdo->query($sql);

        $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_jpgt";
        $all = $pdo->prepare($sql);
        $all->bindValue(':t_jpgt', "t_jpgt");
        $all->execute();

        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

            $pdo->exec("INSERT INTO t_jphis(mcid,cnt,sum,jp,pay,ts,ip,session) VALUES ('$mcid','$cnt','$sum','$info','$pay','$ts','$ip','$session')");
        
                    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
    
    
                    while ($row = $all->fetch()) 
                    {
                        $trophy_300001= htmlspecialchars($row['trophy_300001']);
                        $trophy_300002= htmlspecialchars($row['trophy_300002']);
                    }
    
                    if($trophy_300001 == 0) {
                        $change_trophy = 2;
                        $sql = "UPDATE t_trophy SET trophy_300001 = :change_trophy WHERE mcid = :mcid";
    
                        $all = $pdo->prepare($sql);
                        $all->bindValue(':change_trophy', $change_trophy);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();
                    }

                    if($trophy_300002 == 0 && $pay >= 1500000000) {
                        $change_trophy = 2;
                        $sql = "UPDATE t_trophy SET trophy_300002 = :change_trophy WHERE mcid = :mcid";
    
                        $all = $pdo->prepare($sql);
                        $all->bindValue(':change_trophy', $change_trophy);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();
                    }

        $url = 'ljp.php?session='.$session.'&pay='.$pay;
        header('Location: '.$url);
        
    }
    
?>