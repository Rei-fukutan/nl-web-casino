<?php
include '../function/function.php';

function czpUpdate($mcid,$value,$pdo) {
    $sql = "UPDATE t_curse_t SET czp = :czp WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':czp', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function getUpdate($mcid,$value,$pdo) {
    $sql = "UPDATE t_curse_t SET get = :get WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':get', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function stepUpdate($mcid,$value,$pdo) {
    if($value >= 10) {
        $value = 10;
    }
    $sql = "UPDATE t_curse_t SET step = :step WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':step', $value);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function slotSpin($mcid,$situation,$count,$art_count,$art,$rt,$pdo) {
    if($art >= 1 && $situation == 6) {
        $art--;
        $sql = "UPDATE t_curse_t SET art = :art WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':art', $art);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    
    if($rt >= 1) {
        $rt--;
        $sql = "UPDATE t_curse_t SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    $count++;
    $sql = "UPDATE t_curse_t SET count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    $art_count++;
    $sql = "UPDATE t_curse_t SET art_count = :art_count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':art_count', $art_count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function roleUpdate($mcid,$role,$pdo) {
    $sql = "UPDATE t_curse_t SET role = :role WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':role', $role);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function rtUpdate($mcid,$rt,$addrt,$pdo) {
    if($rt >= 1) {
        $rt--;
        $rt = $rt + $addrt;
        $sql = "UPDATE t_curse_t SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($rt == 0) {
        $rt = $rt + $addrt;
        $sql = "UPDATE t_curse_t SET rt = :rt WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':rt', $rt);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
}

function situationUpdate($mcid,$situation,$pdo) {
    $sql = "UPDATE t_curse_t SET situation = :situation WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':situation', $situation);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function hitUpdate($mcid,$hit,$pdo) {
    $sql = "UPDATE t_curse_t SET hit = :hit WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':hit', $hit);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function stagingUpdate($mcid,$staging,$pdo) {
    $sql = "UPDATE t_curse_t SET staging = :staging WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':staging', $staging);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function countUpdate($mcid,$count,$pdo) {
    $sql = "UPDATE t_curse_t SET count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function artcountUpdate($mcid,$count,$pdo) {
    $sql = "UPDATE t_curse_t SET art_count = :count WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':count', $count);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

function artUpdate($mcid,$count,$pdo) {
    $sql = "UPDATE t_curse_t SET art = :count WHERE mcid = :mcid";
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

    $sql = "SELECT * FROM t_curse_t WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $situation= htmlspecialchars($row['situation']);
        $count= htmlspecialchars($row['count']);
        $art_count= htmlspecialchars($row['art_count']);
        $czp= htmlspecialchars($row['czp']);
        $step= htmlspecialchars($row['step']);
        $role= htmlspecialchars($row['role']);
        $rt= htmlspecialchars($row['rt']);
        $art= htmlspecialchars($row['art']);
        $get= htmlspecialchars($row['get']);
        $hit= htmlspecialchars($row['hit']);
        $staging= htmlspecialchars($row['staging']);
    }   

    $sql = "SELECT * FROM t_setting WHERE name = 'curse_t'";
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

    if($rt == 0 && $never < 600000)
    {
        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    else if($rt == 0) {
        neverUpdate($mcid,-600000,$ts,$ip,"SLOT[Curse]","SPIN",$session,$pdo);

        getUpdate($mcid,$get-600000,$pdo);
        $get -= 600000;
    }

    slotSpin($mcid,$situation,$count,$art_count,$art,$rt,$pdo);

    if($situation == 0){ //通常
        if($setting == 1) {
            $weight_list = [
                'None' => 7807,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 42,  
                'ART' => 1,
            ];
        }
        if($setting == 2) {
            $weight_list = [
                'None' => 7804,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 45,  
                'ART' => 1,
            ];
        }
        if($setting == 3) {
            $weight_list = [
                'None' => 7806,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 47,  
                'ART' => 1,
            ];
        }
        if($setting == 4) {
            $weight_list = [
                'None' => 7799,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 50,  
                'ART' => 1,
            ];
        }
        if($setting == 5) {
            $weight_list = [
                'None' => 7796,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 53,  
                'ART' => 1,
            ];
        }
        if($setting == 6) {
            $weight_list = [
                'None' => 7791,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 58,  
                'ART' => 1,
            ];
        }
        if($setting == 7) {
            $weight_list = [
                'None' => 7784,
                'Bell' => 1000,
                'Replay' => 1000,
                '10CZP' => 100,
                '100CZP' => 40,
                '300CZP' => 5,
                '500CZP' => 5,
                'Bonus' => 65,  
                'ART' => 1,
            ];
        }
    }
    if($situation == 1){ //RB 112.5
        $weight_list = [ //22.5
            'B_Bell10' => 850, //8500
            'B_Bell50' => 100, //5000
            'B_Bell100' => 35, //3500
            'B_Bell500' => 9, //4500
            'B_Bell1000' => 1, //1000
            'ART' => 5,
        ];
    }
    if($situation == 2){ //BB 225
        $weight_list = [
            'B_Bell10' => 850, //8500
            'B_Bell50' => 100, //5000
            'B_Bell100' => 35, //3500
            'B_Bell500' => 9, //4500
            'B_Bell1000' => 1, //1000
            'ART' => 5,
        ];
    }
    if($situation == 3){ //HB 450
        $weight_list = [
            'B_Bell10' => 850, //8500
            'B_Bell50' => 100, //5000
            'B_Bell100' => 35, //3500
            'B_Bell500' => 9, //4500
            'B_Bell1000' => 1, //1000
            'ART' => 5,
        ];
    }
    if($situation == 4){ //CZ
        if($setting == 1) { //成功確率 32.19%
            $weight_list = [ //28.7% & 4.89%
                'CZ_None' => 840,
                'Step1' => 130, //130
                'Step2' => 18, //36
                'Step3' => 7, //21
                'Step10' => 5, //4.89%
            ];
        }
        if($setting == 2) { //成功確率 34.65%
            $weight_list = [ //29.9% & 6.78%
                'CZ_None' => 830,
                'Step1' => 135, //135
                'Step2' => 20, //40
                'Step3' => 8, //24
                'Step10' => 7, //6.78%
            ];
        }
        if($setting == 3) { //成功確率 37.60%
            $weight_list = [ //31.7% & 8.64%
                'CZ_None' => 817,
                'Step1' => 140, //140
                'Step2' => 25, //50
                'Step3' => 9, //27
                'Step10' => 9, //8.64%
            ];
        }
        if($setting == 4) { //成功確率 40.31%
            $weight_list = [ //34.0% & 9.56%
                'CZ_None' => 800,
                'Step1' => 150, //150
                'Step2' => 30, //60
                'Step3' => 10, //30
                'Step10' => 10, //9.56%
            ];
        }
        if($setting == 5) { //成功確率 44.38%
            $weight_list = [ //36.6% & 12.27%
                'CZ_None' => 782,
                'Step1' => 160, //160
                'Step2' => 35, //70
                'Step3' => 12, //36
                'Step10' => 13, //12.27%
            ];
        }
        if($setting == 6) { //成功確率 50.14%
            $weight_list = [ //42.0% & 14.03%
                'CZ_None' => 750,
                'Step1' => 170, //170
                'Step2' => 45, //90
                'Step3' => 20, //60
                'Step10' => 15, //14.03%
            ];
        }
        if($setting == 7) { //成功確率 58.33%
            $weight_list = [ //49.0% & 18.29%
                'CZ_None' => 700,
                'Step1' => 200, //200
                'Step2' => 50, //100
                'Step3' => 30, //90
                'Step10' => 20, //18.29%
            ];
        }
    }
    if($situation == 5){ //CZJudge
        $CZ_None = 10 - $step;
        $weight_list = [
            'JudgeNone' => $CZ_None,
            'JudgeHit' => $step,
        ];
    }
    if($situation == 6){ //RUSH 2
        $weight_list = [
            'Bell' => 4500, //3000
            'Replay' => 5270, //6800
            '10CZP' => 100, //1000
            '100CZP' => 40, //4000
            '300CZP' => 5, //1500
            '500CZP' => 5, //2500
            'Bonus' => 50,  //1012.5
            'GPlus30' => 20,
            'GPlus50' => 6,
            'GPlus100' => 3,
            'GPlus200' => 1,
            
        ];
    }
    if($situation == 7){ //引き戻し
        $weight_list = [
            'None' => 6797,
            'Bell' => 1500,
            'Replay' => 1500,
            '10CZP' => 100,
            '100CZP' => 40,
            '300CZP' => 5,
            '500CZP' => 5,
            'Bonus' => 50,  
            'ART' => 3,
        ];
    }
    if($situation == 8){ //ARTCZ
        $heaven = $step*5;
        $void = $step*195;
        $lost = 2000 - ($step*200);
        $weight_list = [
            'JudgeNone' => $lost,
            'JudgeVoid' => $void,
            'JudgeHeaven' => $heaven,
        ];
    }

    if($situation == 9){ //Void平均71.6G
        $weight_list = [ //平均17.9G
            'VoidEND' => 200,
            'GPlus10' => 300, //3000
            'GPlus20' => 230, //4600
            'GPlus30' => 200, //6000
            'GPlus50' => 60, //3000
            'GPlus100' => 7, //700
            'GPlus200' => 3, //600
        ];
    }

    if($situation == 10){ //Heaven平均851.4G
        $weight_list = [ //平均94.6G
            'HeavenNone' => 630,
            'HGPlus30' => 100, //3000
            'HGPlus50' => 100, //5000
            'HGPlus100' => 100, //10000
            'HGPlus200' => 50, //10000
            'HGPlus300' => 15, //4500
            'HGPlus500' => 5, //2500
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
            '0' => 996,
            '1' => 3,
            '2' => 1,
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

    if ($role == "Bell")
    {
        $result_list = [
            '0' => 995,
            '1' => 3,
            '2' => 1,
            '3' => 1,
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

        $czp += 1;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,1200000,$ts,$ip,"SLOT[Curse]","Bell",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+1200000,$pdo);

        echo "ベル";
    }

    if ($role == "Replay")
    {
        $result_list = [
            '0' => 995,
            '1' => 3,
            '2' => 1,
            '3' => 1,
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

        $czp += 1;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);
        // czpUpdate($mcid,$czp,$pdo);

        echo "リプレイ";
    }

    if ($role == "10CZP") {
        $result_list = [
            '0' => 850,
            '1' => 80,
            '2' => 50,
            '3' => 15,
            '4' => 5,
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

        $czp += 10;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);
        // czpUpdate($mcid,$czp,$pdo);

        echo "10CZP";
    }

    if ($role == "100CZP") {
        $result_list = [
            '0' => 850,
            '1' => 80,
            '2' => 50,
            '3' => 15,
            '4' => 5,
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

        $czp += 100;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);
        // czpUpdate($mcid,$czp,$pdo);

        echo "100CZP";
    }

    if ($role == "300CZP") {
        $result_list = [
            '2' => 2,
            '3' => 3,
            '4' => 5,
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

        $czp += 300;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);
        // czpUpdate($mcid,$czp,$pdo);

        echo "300CZP";
    }

    if ($role == "500CZP") {
        $result_list = [
            '3' => 3,
            '4' => 7,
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

        $czp += 500;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);
        // czpUpdate($mcid,$czp,$pdo);

        echo "500CZP";
    }

    if ($role == "Bonus")
    {
        $result_list = [
            '1' => 100,
            '2' => 250,
            '3' => 250,
            '4' => 250,
            '5' => 150,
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

        if($setting == 1) {
            $log_list = [
                '引き続きお楽しみください' => 1785, //デフォルト１
                'まだまだこれから' => 1785, //デフォルト２
                '資金は足りてる？' => 1785, //デフォルト３
                'CZP獲得を目指して！' => 1785, //デフォルト４
                '計算しやすい' => 400, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                '死を避ければ残すは単純' => 0, //偶数確定
                '見栄えが良い' => 1200, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                '生と死は隣り合わせ' => 100, //奇数確定
                '過度な期待は厳禁' => 100, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 10, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 0, //設定3以上確定
                '温風発生！' => 0, //設定4以上確定
                '真惨劇回避' => 0, //設定5以上確定
                '我に従え' => 0, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 0, //設定1否定
                '地獄と天国' => 125, //設定2否定
                '中途半端は嫌だ' => 125, //設定3否定
                'アップデート' => 125, //設定4否定
                '天国と地獄' => 125, //設定5否定
            ];
        }
        if($setting == 2) {
            $log_list = [
                '引き続きお楽しみください' => 1785, //デフォルト１
                'まだまだこれから' => 1785, //デフォルト２
                '資金は足りてる？' => 1785, //デフォルト３
                'CZP獲得を目指して！' => 1785, //デフォルト４
                '計算しやすい' => 1200, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                '死を避ければ残すは単純' => 100, //偶数確定
                '見栄えが良い' => 400, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                '生と死は隣り合わせ' => 0, //奇数確定
                '過度な期待は厳禁' => 100, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 10, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 0, //設定3以上確定
                '温風発生！' => 0, //設定4以上確定
                '真惨劇回避' => 0, //設定5以上確定
                '我に従え' => 0, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 125, //設定1否定
                '地獄と天国' => 0, //設定2否定
                '中途半端は嫌だ' => 125, //設定3否定
                'アップデート' => 125, //設定4否定
                '天国と地獄' => 125, //設定5否定
            ];
        }
        if($setting == 3) {
            $log_list = [
                '引き続きお楽しみください' => 1720, //デフォルト１
                'まだまだこれから' => 1720, //デフォルト２
                '資金は足りてる？' => 1720, //デフォルト３
                'CZP獲得を目指して！' => 1720, //デフォルト４
                '計算しやすい' => 400, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                '死を避ければ残すは単純' => 0, //偶数確定
                '見栄えが良い' => 1200, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                '生と死は隣り合わせ' => 100, //奇数確定
                '過度な期待は厳禁' => 200, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 20, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 150, //設定3以上確定
                '温風発生！' => 0, //設定4以上確定
                '真惨劇回避' => 0, //設定5以上確定
                '我に従え' => 0, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 125, //設定1否定
                '地獄と天国' => 125, //設定2否定
                '中途半端は嫌だ' => 0, //設定3否定
                'アップデート' => 125, //設定4否定
                '天国と地獄' => 125, //設定5否定
            ];
        }
        if($setting == 4) {
            $log_list = [
                '引き続きお楽しみください' => 1660, //デフォルト１
                'まだまだこれから' => 1660, //デフォルト２
                '資金は足りてる？' => 1660, //デフォルト３
                'CZP獲得を目指して！' => 1660, //デフォルト４
                '計算しやすい' => 1200, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                '死を避ければ残すは単純' => 100, //偶数確定
                '見栄えが良い' => 400, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                '生と死は隣り合わせ' => 0, //奇数確定
                '過度な期待は厳禁' => 400, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 60, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 75, //設定3以上確定
                '温風発生！' => 75, //設定4以上確定
                '真惨劇回避' => 0, //設定5以上確定
                '我に従え' => 0, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 125, //設定1否定
                '地獄と天国' => 125, //設定2否定
                '中途半端は嫌だ' => 125, //設定3否定
                'アップデート' => 0, //設定4否定
                '天国と地獄' => 125, //設定5否定
            ];
        }
        if($setting == 5) {
            $log_list = [
                '引き続きお楽しみください' => 1590, //デフォルト１
                'まだまだこれから' => 1590, //デフォルト２
                '資金は足りてる？' => 1590, //デフォルト３
                'CZP獲得を目指して！' => 1590, //デフォルト４
                '計算しやすい' => 400, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                '死を避ければ残すは単純' => 0, //偶数確定
                '見栄えが良い' => 1200, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                '生と死は隣り合わせ' => 100, //奇数確定
                '過度な期待は厳禁' => 600, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 140, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 50, //設定3以上確定
                '温風発生！' => 50, //設定4以上確定
                '真惨劇回避' => 50, //設定5以上確定
                '我に従え' => 0, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 125, //設定1否定
                '地獄と天国' => 125, //設定2否定
                '中途半端は嫌だ' => 125, //設定3否定
                'アップデート' => 125, //設定4否定
                '天国と地獄' => 0, //設定5否定
            ];
        }
        if($setting == 6) {
            $log_list = [
                '引き続きお楽しみください' => 1500, //デフォルト１
                'まだまだこれから' => 1500, //デフォルト２
                '資金は足りてる？' => 1500, //デフォルト３
                'CZP獲得を目指して！' => 1500, //デフォルト４
                '計算しやすい' => 1200, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                '死を避ければ残すは単純' => 100, //偶数確定
                '見栄えが良い' => 400, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                '生と死は隣り合わせ' => 0, //奇数確定
                '過度な期待は厳禁' => 800, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 300, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 40, //設定3以上確定
                '温風発生！' => 40, //設定4以上確定
                '真惨劇回避' => 40, //設定5以上確定
                '我に従え' => 30, //設定6以上確定
                '絶対遵守' => 0, //設定7以上確定
                '惨劇回避' => 100, //設定1否定
                '地獄と天国' => 100, //設定2否定
                '中途半端は嫌だ' => 100, //設定3否定
                'アップデート' => 100, //設定4否定
                '天国と地獄' => 100, //設定5否定
            ];
        }
        if($setting == 7) {
            $log_list = [
                '引き続きお楽しみください' => 1500, //デフォルト１
                'まだまだこれから' => 1500, //デフォルト２
                '資金は足りてる？' => 1500, //デフォルト３
                'CZP獲得を目指して！' => 1500, //デフォルト４
                '計算しやすい' => 400, //偶数示唆(弱)
                '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                '死を避ければ残すは単純' => 0, //偶数確定
                '見栄えが良い' => 1200, //奇数示唆(弱)
                '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                '生と死は隣り合わせ' => 100, //奇数確定
                '過度な期待は厳禁' => 800, //高設定示唆(弱)
                'やる価値がある、少なくとも今は' => 300, //高設定示唆(強)
                '今日も風が気持ちいいですね。' => 30, //設定3以上確定
                '温風発生！' => 30, //設定4以上確定
                '真惨劇回避' => 30, //設定5以上確定
                '我に従え' => 30, //設定6以上確定
                '絶対遵守' => 30, //設定7以上確定
                '惨劇回避' => 100, //設定1否定
                '地獄と天国' => 100, //設定2否定
                '中途半端は嫌だ' => 100, //設定3否定
                'アップデート' => 100, //設定4否定
                '天国と地獄' => 100, //設定5否定
            ];
        }
        $log_number = random_int(1, array_sum($log_list));
        $total_weight = 0;
        foreach ($log_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($log_number <= $total_weight)
            {
                $log = $name;
                break;
            }
        }
        $sql = "UPDATE t_curse_t SET log = :log WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':log', $log);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        hitUpdate($mcid,1,$pdo);

        echo "ボーナス";
    }

    if ($role == "B_Bell10")
    {
        $result_list = [
            '0' => 4975,
            '1' => 15,
            '2' => 7,
            '3' => 3,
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

        $czp += 10;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,2400000,$ts,$ip,"SLOT[Curse]","BONUS",$session,$pdo);
        fptUpdate($mcid,4,$ts,$ip,"SLOT[Curse]",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+2800000,$pdo);

        echo "ボーナスベル10";
    }

    if ($role == "B_Bell50")
    {
        $result_list = [
            '0' => 4950,
            '1' => 15,
            '2' => 25,
            '3' => 8,
            '4' => 2,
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

        $czp += 50;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,2400000,$ts,$ip,"SLOT[Curse]","BONUS",$session,$pdo);
        fptUpdate($mcid,4,$ts,$ip,"SLOT[Curse]",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+2800000,$pdo);

        echo "ボーナスベル50";
    }

    if ($role == "B_Bell100")
    {
        $result_list = [
            '0' => 4900,
            '1' => 30,
            '2' => 50,
            '3' => 15,
            '4' => 5,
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

        $czp += 100;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,2400000,$ts,$ip,"SLOT[Curse]","BONUS",$session,$pdo);
        fptUpdate($mcid,4,$ts,$ip,"SLOT[Curse]",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+2800000,$pdo);

        echo "ボーナスベル100";
    }

    if ($role == "B_Bell500")
    {
        $result_list = [
            '2' => 2,
            '3' => 4,
            '4' => 4,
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

        $czp += 500;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,2400000,$ts,$ip,"SLOT[Curse]","BONUS",$session,$pdo);
        fptUpdate($mcid,4,$ts,$ip,"SLOT[Curse]",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+2800000,$pdo);

        echo "ボーナスベル500";
    }

    if ($role == "B_Bell1000")
    {
        $result_list = [
            '3' => 2,
            '4' => 8,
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

        $czp += 1000;
        roleUpdate($mcid,$role,$pdo);
        stagingUpdate($mcid,$staging,$pdo);
        neverUpdate($mcid,2400000,$ts,$ip,"SLOT[Curse]","BONUS",$session,$pdo);
        fptUpdate($mcid,4,$ts,$ip,"SLOT[Curse]",$session,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        getUpdate($mcid,$get+2800000,$pdo);

        echo "ボーナスベル1000";
    }

    if ($role == "CZ_None")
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
        rtUpdate($mcid,$rt,1,$pdo);

        echo "CZハズレ";
    }

    if ($role == "Step1")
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
        stepUpdate($mcid,$step+1,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "Step1";
    }

    if ($role == "Step2")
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
        stepUpdate($mcid,$step+2,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "Step2";
    }

    if ($role == "Step3")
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
        stepUpdate($mcid,$step+3,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "Step3";
    }

    if ($role == "Step10")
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
        stepUpdate($mcid,10,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "Step10";
    }

    if ($role == "JudgeNone")
    {
        $result_list = [
            '1' => 60,
            '2' => 25,
            '3' => 10,
            '4' => 5,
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
        rtUpdate($mcid,$rt,1,$pdo);
        if($art == 0){
            situationUpdate($mcid,0,$pdo);
        }
        if($art >= 1){
            situationUpdate($mcid,6,$pdo);
        }

        echo "JudgeNone";
    }

    if ($role == "JudgeHit")
    {
        $result_list = [
            '1' => 10,
            '2' => 10,
            '3' => 40,
            '4' => 30,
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
        rtUpdate($mcid,$rt,1,$pdo);
        hitUpdate($mcid,2,$pdo);
        czpUpdate($mcid,0,$pdo);
        getUpdate($mcid,0,$pdo);

        echo "JudgeHit";
    }

    if ($role == "JudgeVoid")
    {
        $result_list = [
            '1' => 10,
            '2' => 15,
            '3' => 45,
            '4' => 20,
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
        rtUpdate($mcid,$rt,1,$pdo);
        hitUpdate($mcid,3,$pdo);

        echo "JudgeVoid";
    }

    if ($role == "JudgeHeaven")
    {
        $result_list = [
            '1' => 10,
            '2' => 15,
            '3' => 45,
            '4' => 20,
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
        rtUpdate($mcid,$rt,1,$pdo);
        hitUpdate($mcid,4,$pdo);

        echo "JudgeHeaven";
    }

    if ($role == "ART")
    {
        $result_list = [
            '1' => 10,
            '2' => 10,
            '3' => 10,
            '4' => 40,
            '5' => 30,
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
        rtUpdate($mcid,$rt,1,$pdo);
        hitUpdate($mcid,2,$pdo);
        if($art == 0){
            czpUpdate($mcid,0,$pdo);
        }
        if($get < 0){
            getUpdate($mcid,0,$pdo);
        }

        echo "ART";
    }

    if ($role == "VoidEND")
    {
        $result_list = [
            '1' => 80,
            '2' => 15,
            '3' => 4,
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
        rtUpdate($mcid,$rt,1,$pdo);
        situationUpdate($mcid,6,$pdo);

        echo "VoidEND";
    }

    if ($role == "GPlus10")
    {
        $result_list = [
            '1' => 15,
            '2' => 30,
            '3' => 45,
            '4' => 7,
            '5' => 3,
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
        artUpdate($mcid,$art+10,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus10";
    }

    if ($role == "GPlus20")
    {
        $result_list = [
            '1' => 10,
            '2' => 20,
            '3' => 50,
            '4' => 15,
            '5' => 5,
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
        artUpdate($mcid,$art+20,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus20";
    }

    if ($role == "GPlus30")
    {
        $result_list = [
            '1' => 10,
            '2' => 15,
            '3' => 50,
            '4' => 20,
            '5' => 5,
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
        artUpdate($mcid,$art+30,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus30";
    }

    if ($role == "GPlus50")
    {
        $result_list = [
            '1' => 5,
            '2' => 10,
            '3' => 45,
            '4' => 30,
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
        artUpdate($mcid,$art+50,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus50";
    }

    if ($role == "GPlus100")
    {
        $result_list = [
            '1' => 5,
            '2' => 5,
            '3' => 10,
            '4' => 50,
            '5' => 30,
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
        artUpdate($mcid,$art+100,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus100";
    }

    if ($role == "GPlus200")
    {
        $result_list = [
            '1' => 5,
            '2' => 5,
            '3' => 10,
            '4' => 50,
            '5' => 30,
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
        artUpdate($mcid,$art+200,$pdo);
        hitUpdate($mcid,5,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "GPlus200";
    }

    if ($role == "HeavenNone")
    {
        $result_list = [
            '0' => 70,
            '1' => 20,
            '2' => 6,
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
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HeavenNone";
    }

    if ($role == "HGPlus30")
    {
        $result_list = [
            '1' => 15,
            '2' => 30,
            '3' => 45,
            '4' => 7,
            '5' => 3,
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
        artUpdate($mcid,$art+30,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus30";
    }

    if ($role == "HGPlus50")
    {
        $result_list = [
            '1' => 10,
            '2' => 20,
            '3' => 50,
            '4' => 15,
            '5' => 5,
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
        artUpdate($mcid,$art+50,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus50";
    }

    if ($role == "HGPlus100")
    {
        $result_list = [
            '1' => 10,
            '2' => 15,
            '3' => 50,
            '4' => 20,
            '5' => 5,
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
        artUpdate($mcid,$art+100,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus100";
    }

    if ($role == "HGPlus200")
    {
        $result_list = [
            '1' => 5,
            '2' => 10,
            '3' => 45,
            '4' => 30,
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
        artUpdate($mcid,$art+200,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus200";
    }

    if ($role == "HGPlus300")
    {
        $result_list = [
            '1' => 5,
            '2' => 5,
            '3' => 10,
            '4' => 50,
            '5' => 30,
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
        artUpdate($mcid,$art+300,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus300";
    }

    if ($role == "HGPlus500")
    {
        $result_list = [
            '1' => 5,
            '2' => 5,
            '3' => 10,
            '4' => 50,
            '5' => 30,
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
        artUpdate($mcid,$art+500,$pdo);
        hitUpdate($mcid,6,$pdo);
        rtUpdate($mcid,$rt,1,$pdo);

        echo "HGPlus500";
    }

    if($situation == 1 && $count >= 4) {
        if($art >= 1){
            situationUpdate($mcid,6,$pdo);
        }
        else {
            $situation = 0;
            situationUpdate($mcid,0,$pdo);
        }
    }
    if($situation == 2 && $count >= 9) {
        if($art >= 1){
            situationUpdate($mcid,6,$pdo);
        }
        else {
            $situation = 0;
            situationUpdate($mcid,0,$pdo);
        }
    }
    if($situation == 3 && $count >= 19) {
        if($art >= 1){
            situationUpdate($mcid,6,$pdo);
        }
        else {
            $situation = 0;
            situationUpdate($mcid,0,$pdo);
        }
    }
    if($situation == 4 && $count >= 9 && $art == 0) {
        situationUpdate($mcid,5,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 4 && $count >= 9 && $art >= 1) {
        situationUpdate($mcid,8,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 5 && $count >= 21) {
        situationUpdate($mcid,0,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 6 && $art == 1) {
        situationUpdate($mcid,7,$pdo);
        countUpdate($mcid,0,$pdo);
        artcountUpdate($mcid,0,$pdo);
    }
    if($situation == 7 && $count >= 499) {
        situationUpdate($mcid,0,$pdo);
    }
    if($situation == 8 && $count >= 99) {
        situationUpdate($mcid,3,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 10 && $count >= 4 && $role == "HeavenNone") {
        situationUpdate($mcid,6,$pdo);
    }
    if(($situation == 0 || $situation == 7) && $czp >= 1000 && $role != "Bonus") {
        $czp -= 1000;
        situationUpdate($mcid,4,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        stepUpdate($mcid,1,$pdo);
        countUpdate($mcid,0,$pdo);
    }
    if($situation == 6 && $czp >= 300 && $role != "Bonus") {
        $czp -= 300;
        situationUpdate($mcid,4,$pdo);
        // czpUpdate($mcid,$czp,$pdo);
        stepUpdate($mcid,1,$pdo);
        countUpdate($mcid,0,$pdo);
    }

    czpUpdate($mcid,$czp,$pdo);


    if($staging == 0) {
        $url = 'slot_top_t.php?session='.$session;
        header('Location: '.$url);
    }
    if($staging >= 1) {
        $url = 'slot_staging_t.php?session='.$session.'&staging='.$staging;
        header('Location: '.$url);
    }
    
?>