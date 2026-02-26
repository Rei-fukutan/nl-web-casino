<?php
include '../function/function.php';

function slotSpin($mcid,$count,$rt,$pdo) {

    if($rt >= 1) {
        $rt--;
        $sql = "UPDATE t_slot_v SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    $count++;
    $sql = "UPDATE t_slot_v SET count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function roleUpdate($mcid,$role,$pdo) {
    $sql = "UPDATE t_slot_v SET role = :role WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':role', $role);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function rtUpdate($mcid,$rt,$addrt,$pdo) {
    if($rt >= 1) {
        $rt--;
        $rt = $rt + $addrt;
        $sql = "UPDATE t_slot_v SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($rt == 0) {
        $rt = $rt + $addrt;
        $sql = "UPDATE t_slot_v SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
}

function situationUpdate($mcid,$situation,$pdo) {
    $sql = "UPDATE t_slot_v SET situation = :situation WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':situation', $situation);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function hitUpdate($mcid,$hit,$pdo) {
    $sql = "UPDATE t_slot_v SET hit = :hit WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':hit', $hit);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function stagingUpdate($mcid,$staging,$pdo) {
    $sql = "UPDATE t_slot_v SET staging = :staging WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':staging', $staging);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function countUpdate($mcid,$count,$pdo) {
    $sql = "UPDATE t_slot_v SET count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function bonusCntUpdate($mcid,$bonus_cnt,$pdo) {
    $bonus_cnt ++;
    $sql = "UPDATE t_slot_v SET bonus_cnt = :bonus_cnt WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':bonus_cnt', $bonus_cnt);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function spinCntUpdate($mcid,$spin_cnt,$pdo) {
    $spin_cnt ++;
    $sql = "UPDATE t_slot_v SET spin_cnt = :spin_cnt WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':spin_cnt', $spin_cnt);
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

    $sql = "SELECT * FROM t_slot_v WHERE mcid = :mcid";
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
            $bonus_cnt= htmlspecialchars($row['bonus_cnt']);
            $spin_cnt= htmlspecialchars($row['spin_cnt']);
        }   

        $setting = getSetting("re_v",$pdo);

        $carat = caratSelect($mcid,$pdo);
        $session = sessionUpdate($mcid,$pdo);

        echo "RT:";
        echo $rt;
        echo "<br>";
        echo number_format($never);
        echo "<br>";

            if($rt == 0) {
                caratUpdate($mcid,-300000,$pdo);
            }

            slotSpin($mcid,$count,$rt,$pdo);
            if($situation == 0){
                spinCntUpdate($mcid,$spin_cnt,$pdo);
            }

    if(!isset($_POST["role_select"])) 
    {
        if($situation == 0){ //通常
            if($setting == 1) {
                $weight_list = [
                    'None' => 6330,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 40,
                ];
            }
            if($setting == 2) {
                $weight_list = [
                    'None' => 6327,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 43,
                ];
            }
            if($setting == 3) {
                $weight_list = [
                    'None' => 6323,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 47,
                ];
            }
            if($setting == 4) {
                $weight_list = [
                    'None' => 6320,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 50,
                ];
            }
            if($setting == 5) {
                $weight_list = [
                    'None' => 6318,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 52,
                ];
            }
            if($setting == 6) {
                $weight_list = [
                    'None' => 6315,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 55,
                ];
            }
            if($setting == 7) {
                $weight_list = [
                    'None' => 6310,
                    'Bell' => 1660,
                    'Replay' => 1370,
                    'Melon' => 370,
                    'Cherry' => 230,
                    'N_Bonus' => 60,
                ];
            }
        }
        if($situation == 1){ //RT
            $weight_list = [
                'None' => 152,
                'Bell' => 166,
                'Replay' => 617,
                'Melon' => 37,
                'Cherry' => 23,
                'Bonus' => 5,
            ];
        }
        if($situation == 2){ //CZ
            $weight_list = [
                'InfNone' => 870,
                'Inf' => 130,
            ];
        }
        if($situation == 3){ //InfRT
            $weight_list = [
                'None' => 152,
                'Bell' => 166,
                'Replay' => 617,
                'Melon' => 37,
                'Cherry' => 23,
                'Bonus' => 5,
            ];
        }
        if($situation == 4){ //RB
            if($setting == 1) {
                $weight_list = [
                    'B_Bell' => 9994,
                    'B_Void' => 6,
                ];
            }
            if($setting == 2) {
                $weight_list = [
                    'B_Bell' => 9993,
                    'B_Void' => 7,
                ];
            }
            if($setting == 3) {
                $weight_list = [
                    'B_Bell' => 9992,
                    'B_Void' => 8,
                ];
            }
            if($setting == 4) {
                $weight_list = [
                    'B_Bell' => 9991,
                    'B_Void' => 9,
                ];
            }
            if($setting == 5) {
                $weight_list = [
                    'B_Bell' => 9990,
                    'B_Void' => 10,
                ];
            }
            if($setting == 6) {
                $weight_list = [
                    'B_Bell' => 9989,
                    'B_Void' => 11,
                ];
            }
            if($setting == 7) {
                $weight_list = [
                    'B_Bell' => 9988,
                    'B_Void' => 12,
                ];
            }
        }
        if($situation == 5){ //BB-W
            if($setting == 1) {
                $weight_list = [
                    'B_Bell' => 9994,
                    'B_Void' => 6,
                ];
            }
            if($setting == 2) {
                $weight_list = [
                    'B_Bell' => 9993,
                    'B_Void' => 7,
                ];
            }
            if($setting == 3) {
                $weight_list = [
                    'B_Bell' => 9992,
                    'B_Void' => 8,
                ];
            }
            if($setting == 4) {
                $weight_list = [
                    'B_Bell' => 9991,
                    'B_Void' => 9,
                ];
            }
            if($setting == 5) {
                $weight_list = [
                    'B_Bell' => 9990,
                    'B_Void' => 10,
                ];
            }
            if($setting == 6) {
                $weight_list = [
                    'B_Bell' => 9989,
                    'B_Void' => 11,
                ];
            }
            if($setting == 7) {
                $weight_list = [
                    'B_Bell' => 9988,
                    'B_Void' => 12,
                ];
            }
        }
        if($situation == 6){ //BB-B
            if($setting == 1) {
                $weight_list = [
                    'B_Bell' => 9994,
                    'B_Void' => 6,
                ];
            }
            if($setting == 2) {
                $weight_list = [
                    'B_Bell' => 9993,
                    'B_Void' => 7,
                ];
            }
            if($setting == 3) {
                $weight_list = [
                    'B_Bell' => 9992,
                    'B_Void' => 8,
                ];
            }
            if($setting == 4) {
                $weight_list = [
                    'B_Bell' => 9991,
                    'B_Void' => 9,
                ];
            }
            if($setting == 5) {
                $weight_list = [
                    'B_Bell' => 9990,
                    'B_Void' => 10,
                ];
            }
            if($setting == 6) {
                $weight_list = [
                    'B_Bell' => 9989,
                    'B_Void' => 11,
                ];
            }
            if($setting == 7) {
                $weight_list = [
                    'B_Bell' => 9988,
                    'B_Void' => 12,
                ];
            }
        }
        if($situation == 7){ //BB-R
            if($setting == 1) {
                $weight_list = [
                    'B_Bell' => 9994,
                    'B_Void' => 6,
                ];
            }
            if($setting == 2) {
                $weight_list = [
                    'B_Bell' => 9993,
                    'B_Void' => 7,
                ];
            }
            if($setting == 3) {
                $weight_list = [
                    'B_Bell' => 9992,
                    'B_Void' => 8,
                ];
            }
            if($setting == 4) {
                $weight_list = [
                    'B_Bell' => 9991,
                    'B_Void' => 9,
                ];
            }
            if($setting == 5) {
                $weight_list = [
                    'B_Bell' => 9990,
                    'B_Void' => 10,
                ];
            }
            if($setting == 6) {
                $weight_list = [
                    'B_Bell' => 9989,
                    'B_Void' => 11,
                ];
            }
            if($setting == 7) {
                $weight_list = [
                    'B_Bell' => 9988,
                    'B_Void' => 12,
                ];
            }
        }
        if($situation == 8){ //BB-V
            $weight_list = [
                'B_Bell' => 980,
                'B_GPlus' => 20,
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
    }
    else{
        $role = $_POST["role_select"];
    }

    if ($role == "None")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 982,
                '1' => 10,
                '2' => 6,
                '3' => 2,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '0' => 990,
                '1' => 6,
                '2' => 3,
                '3' => 1,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '0' => 996,
                '1' => 3,
                '2' => 1,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '0' => 999,
                '1' => 1,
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

        echo "ハズレ";
    }

    if ($role == "Bell")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 975,
                '1' => 15,
                '2' => 7,
                '3' => 3,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '0' => 985,
                '1' => 10,
                '2' => 4,
                '3' => 1,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '0' => 995,
                '1' => 3,
                '2' => 1,
                '3' => 1,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '0' => 998,
                '1' => 1,
                '2' => 1,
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
        caratUpdate($mcid,600000,$pdo);

        echo "ベル";
    }

    if ($role == "Replay")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 975,
                '1' => 15,
                '2' => 7,
                '3' => 3,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '0' => 985,
                '1' => 10,
                '2' => 4,
                '3' => 1,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '0' => 995,
                '1' => 3,
                '2' => 1,
                '3' => 1,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '0' => 998,
                '1' => 1,
                '2' => 1,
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
        rtUpdate($mcid,$rt,1,$pdo);

        echo "リプレイ";
    }

    if ($role == "Melon")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 500,
                '1' => 300,
                '2' => 150,
                '3' => 45,
                '4' => 5,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '0' => 750,
                '1' => 140,
                '2' => 70,
                '3' => 35,
                '4' => 5,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '0' => 850,
                '1' => 80,
                '2' => 50,
                '3' => 15,
                '4' => 5,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '0' => 981,
                '1' => 10,
                '2' => 5,
                '3' => 3,
                '4' => 1,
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
        caratUpdate($mcid,600000,$pdo);

        echo "スイカ";
    }

    if ($role == "Cherry")
    {
        if($mode == 0) {
            $result_list = [
                '0' => 400,
                '1' => 300,
                '2' => 200,
                '3' => 90,
                '4' => 10,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '0' => 700,
                '1' => 150,
                '2' => 90,
                '3' => 50,
                '4' => 10,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '0' => 900,
                '1' => 50,
                '2' => 30,
                '3' => 15,
                '4' => 5,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '0' => 968,
                '1' => 15,
                '2' => 10,
                '3' => 5,
                '4' => 2,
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
        caratUpdate($mcid,400000,$pdo);

        echo "チェリー";
    }

    if ($role == "N_Bonus")
    {
        if($mode == 0) {
            $result_list = [
                '1' => 50,
                '2' => 100,
                '3' => 500,
                '4' => 300,
                '5' => 50,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '1' => 50,
                '2' => 150,
                '3' => 400,
                '4' => 300,
                '5' => 100,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '1' => 100,
                '2' => 250,
                '3' => 250,
                '4' => 250,
                '5' => 150,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '1' => 200,
                '2' => 200,
                '3' => 200,
                '4' => 200,
                '5' => 200,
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
        bonusCntUpdate($mcid,$bonus_cnt,$pdo);

        echo "ボーナス";
    }

    if ($role == "Bonus")
    {
        if($mode == 0) {
            $result_list = [
                '1' => 50,
                '2' => 100,
                '3' => 500,
                '4' => 300,
                '5' => 50,
            ];
        }
        if($mode == 1) {
            $result_list = [
                '1' => 50,
                '2' => 150,
                '3' => 400,
                '4' => 300,
                '5' => 100,
            ];
        }
        if($mode == 2) {
            $result_list = [
                '1' => 100,
                '2' => 250,
                '3' => 250,
                '4' => 250,
                '5' => 150,
            ];
        }
        if($mode == 3) {
            $result_list = [
                '1' => 200,
                '2' => 200,
                '3' => 200,
                '4' => 200,
                '5' => 200,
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

        echo "ボーナス";
    }

    if ($role == "B_Bell")
    {
        $result_list = [
            '0' => 4950,
            '1' => 30,
            '2' => 16,
            '3' => 3,
            '4' => 1,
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
        caratUpdate($mcid,1500000,$pdo);

        echo "ボーナスベル";
    }

    if ($role == "B_Void")
    {
        $result_list = [
            '1' => 100,
            '2' => 150,
            '3' => 150,
            '4' => 200,
            '5' => 400,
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

        echo "Void";
    }

    if ($role == "B_GPlus")
    {
        $result_list = [
            '1' => 10,
            '2' => 10,
            '3' => 10,
            '4' => 60,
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
        hitUpdate($mcid,4,$pdo);

        echo "G上乗せ";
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

    if($situation == 1 && $count >= 29) {
        situationUpdate($mcid,0,$pdo);
    }
    if($situation == 2 && $count >= 4) {
        situationUpdate($mcid,0,$pdo);
    }
    if($situation == 3 && $count >= 9998) {
        situationUpdate($mcid,0,$pdo);
    }
    if($situation == 4 && $count >= 9) {
        situationUpdate($mcid,0,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 5 && $count >= 21) {
        situationUpdate($mcid,0,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 6 && $count >= 17) {
        situationUpdate($mcid,1,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 7 && $count >= 13) {
        situationUpdate($mcid,2,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 8 && $count >= 99) {
        situationUpdate($mcid,3,$pdo);
        countUpdate($mcid,0,$pdo);
    }


    if($staging == 0) {
        $url = 'slot_top_v.php?session='.$session;
        header('Location: '.$url);
    }
    if($staging >= 1) {
        $url = 'slot_staging_v.php?session='.$session.'&staging='.$staging;
        header('Location: '.$url);
    }
    
?>