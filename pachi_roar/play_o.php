<?php
include '../function/function.php';

function slotSpin($mcid,$count,$rt,$pdo) {

    if($rt >= 1) {
        $rt--;
        $sql = "UPDATE t_roar_o SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
        $count++;
        $sql = "UPDATE t_roar_o SET count = :count WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':count', $count);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
}

function roleUpdate($mcid,$role,$pdo) {
    $sql = "UPDATE t_roar_o SET role = :role WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':role', $role);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function rtUpdate($mcid,$rt,$addrt,$pdo) {
    if($rt >= 1) {
        $rt--;
        $rt = $rt + $addrt;
        $sql = "UPDATE t_roar_o SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($rt == 0) {
        $rt = $rt + $addrt;
        $sql = "UPDATE t_roar_o SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
}

function situationUpdate($mcid,$situation,$pdo) {
    $sql = "UPDATE t_roar_o SET situation = :situation WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':situation', $situation);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function hitUpdate($mcid,$hit,$pdo) {
    $sql = "UPDATE t_roar_o SET hit = :hit WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':hit', $hit);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function stagingUpdate($mcid,$staging,$pdo) {
    $sql = "UPDATE t_roar_o SET staging = :staging WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':staging', $staging);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function countUpdate($mcid,$count,$pdo) {
    $sql = "UPDATE t_roar_o SET count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

    $mcid = $_POST["mcid"];
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"] ;
    
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $sql = "SELECT * FROM t_roar_o WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $mode= htmlspecialchars($row['mode']);
        $situation= htmlspecialchars($row['situation']);
        $count= htmlspecialchars($row['count']);
        $role= htmlspecialchars($row['role']);
        $rt= htmlspecialchars($row['rt']);
        $get= htmlspecialchars($row['get']);
        $hit= htmlspecialchars($row['hit']);
    }   

    $sql = "SELECT * FROM t_setting WHERE name = 'roar_o'";
    $all = $pdo->prepare($sql);
    $all->execute(); 

    while ($row = $all->fetch()) {
        $setting= htmlspecialchars($row['setting']);
    }   

    $never = neverSelect($mcid,$pdo);
    $session = sessionUpdate($mcid,$pdo);

    echo "RT:";
    echo $rt;
    echo "<br>";
    echo number_format($never);
    echo "<br>";


        if($rt == 0 && $never < 1000000)
        {
            $url = 'shortage.php?session='.$session;
            header('Location: '.$url);
            exit;
        }
        else if($rt == 0) {
            neverUpdate($mcid,-1000000,$ts,$ip,"ROAR","SPIN",$session,$pdo);
        }

        slotSpin($mcid,$count,$rt,$pdo);

    if($situation == 0){ //通常
        if($setting == 1) {
            $weight_list = [
                'None' => 63,
                'Spin' => 37,
            ];
        }
        if($setting == 2) {
            $weight_list = [
                'None' => 61,
                'Spin' => 39,
            ];
        }
        if($setting == 3) {
            $weight_list = [
                'None' => 59,
                'Spin' => 41,
            ];
        }
        if($setting == 4) {
            $weight_list = [
                'None' => 57,
                'Spin' => 43,
            ];
        }
        if($setting == 5) {
            $weight_list = [
                'None' => 55,
                'Spin' => 45,
            ];
        }
        if($setting == 6) {
            $weight_list = [
                'None' => 53,
                'Spin' => 47,
            ];
        }
        if($setting == 7) {
            $weight_list = [
                'None' => 40,
                'Spin' => 60,
            ];
        }
    }
    if($situation == 1){ //SPIN
        $weight_list = [
            'SpinNone' => 318,
            'Hit' => 1,
        ];
    }
    if($situation == 2){ //FEVER
        $weight_list = [
            'Reward' => 1,
        ];
    }
    if($situation == 3){ //RUSH CHALLENGE
        $weight_list = [
            'Miss' => 41,
            'RUSH' => 59,
        ];
        // $weight_list = [
        //     'Miss' => 0,
        //     'RUSH' => 100,
        // ];
    }
    if($situation == 4){ //SPECIAL FEVER
        $weight_list = [
            'Reward' => 1,
        ];
    }
    if($situation == 5){ //ST 100
        $weight_list = [
            'SpinNone' => 318,
            'Hit' => 1,
        ];
    }
    if($situation == 6){ //ST 163
        $weight_list = [
            'RushNone' => 98,
            'RushHit' => 1,
        ];
    }
        
    $result_number = random_int(1, array_sum($weight_list));
    
    $total_weight = 0;
    foreach ($weight_list as $name => $weight)
    {
        $total_weight += $weight;
        if ($result_number <= $total_weight)
        {
            $role = $name;
            break;
        }
    }

    if ($role == "None")
    {
        $result_list = [
            '0' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);

        echo "ハズレ";
    }

    if ($role == "Spin")
    {
        $result_list = [
            '0' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,0,1,$pdo);
        situationUpdate($mcid,1,$pdo);

        echo "SPIN";
    }

    if ($role == "SpinNone")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 78000,
                '1' => 1100,
                '2' => 500,
                '3' => 300,
                '4' => 90,
                '5' => 1,
            ];
        }

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);

        if($situation == 1) {
            situationUpdate($mcid,0,$pdo);
        }
        

        echo "SpinNone";
    }

    if ($role == "Hit")
    {
        if($mode == 0) {
            $result_list = [
                '1' => 30,
                '2' => 120,
                '3' => 300,
                '4' => 500,
                '5' => 50,
            ];
        }

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        hitUpdate($mcid,1,$pdo);

        echo "当選";
    }

    if ($role == "Reward")
    {
        $result_list = [
            '0' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        $count++;
        $sql = "UPDATE t_roar_o SET count = :count WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':count', $count);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,21000000,$ts,$ip,"ROAR","BONUS",$session,$pdo);
        fptUpdate($mcid,10,$ts,$ip,"ROAR",$session,$pdo);

        $get = $get + 22000000;

        $sql = "UPDATE t_roar_o SET get = :get WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':get', $get);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        echo "Reward";
    }

    if ($role == "Miss")
    {
        $result_list = [
            '1' => 50,
            '2' => 30,
            '3' => 15,
            '4' => 4,
            '5' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,0,100,$pdo);
        situationUpdate($mcid,5,$pdo);

        echo "Miss";
    }

    if ($role == "RUSH")
    {
        $result_list = [
            '1' => 10,
            '2' => 20,
            '3' => 35,
            '4' => 25,
            '5' => 10,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        hitUpdate($mcid,2,$pdo);

        echo "RUSH";
    }

    if ($role == "RushNone")
    {
        $result_list = [
            '0' => 19000,
            '1' => 500,
            '2' => 300,
            '3' => 150,
            '4' => 40,
            '5' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);

        if($situation == 1) {
            situationUpdate($mcid,0,$pdo);
        }
        

        echo "SpinNone";
    }

    if ($role == "RushHit")
    {
        $result_list = [
            '1' => 30,
            '2' => 120,
            '3' => 300,
            '4' => 500,
            '5' => 50,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        hitUpdate($mcid,3,$pdo);

        echo "RUSH当選";
    }

    if ($role == "InfNone")
    {
        $result_list = [
            '0' => 700,
            '1' => 150,
            '2' => 90,
            '3' => 50,
            '4' => 10,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);

        echo "InfNone";
    }

    if ($role == "Inf")
    {
        $result_list = [
            '1' => 100,
            '2' => 200,
            '3' => 300,
            '4' => 200,
            '5' => 200,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $staging = $name;
                break;
            }
        }

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        hitUpdate($mcid,2,$pdo);

        echo "Inf";
    }

    if($situation == 2 && $count >= 3) {
        situationUpdate($mcid,3,$pdo);

        $sql = "UPDATE t_roar_o SET count = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    if($situation == 3 && $count >= 9998) {
        situationUpdate($mcid,0,$pdo);
    }
    if($situation == 4 && $count >= 10) {
        situationUpdate($mcid,6,$pdo);
        countUpdate($mcid,0,$pdo);
        $sql = "UPDATE t_roar_o SET rt = 163 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    if($situation == 5 && $rt == 0) {
        situationUpdate($mcid,0,$pdo);

        $sql = "UPDATE t_roar_o SET get = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    if($situation == 6 && $rt == 0) {
        situationUpdate($mcid,0,$pdo);
        countUpdate($mcid,0,$pdo);

        if($get >= 3000000000) {
            trophyUpdate($mcid,"trophy_600001",0,2,$pdo);
        }

        $sql = "UPDATE t_roar_o SET get = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }


    if($staging == 0) {
        $url = 'roar_top_o.php?session='.$session;
        header('Location: '.$url);
    }
    if($staging >= 1) {
        $url = 'staging_o.php?session='.$session.'&staging='.$staging;
        header('Location: '.$url);
    }
    
?>