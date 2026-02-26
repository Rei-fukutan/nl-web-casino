<?php
    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:../user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

    $cnt = 0;

    if (isset($_GET["session"]))
    {
        $session = $_GET["session"]; 

        $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $cnt = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE session = :session";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', "$session");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);  
            $password= htmlspecialchars($row['password']);  
            $never= htmlspecialchars($row['never']); 
            $fpt= htmlspecialchars($row['fpt']); 
            $set_trophy= $row['set_trophy'];   
            $name_span= htmlspecialchars($row['name_span']); 
            $vippt= htmlspecialchars($row['vippt']); 
        }   

        $sql = "SELECT * FROM t_curse WHERE mcid = :mcid";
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
            $log= htmlspecialchars($row['log']);
        }  
    }

    if($cnt == 1)
    {
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>スロット[Fortless] トップ</title>
                <style>
                body {
                font-family: Arial, sans-serif;
                background-color: #f5f5f5;
                color: #333;
                margin: 0;
                padding: 0;
                }

                .wrapper {
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
                }

                h1 {
                color: #ff0000;
                }

                h2 {
                color: #333;
                }

                h3 {
                color: #555;
                }

                hr {
                border: 0;
                border-top: 1px solid #ccc;
                margin: 20px 0;
                }

                table {
                border-collapse: collapse;
                width: 100%;
                }

                th, td {
                padding: 8px;
                text-align: left;
                border-bottom: 1px solid #ddd;
                }

                th {
                background-color: #f5f5f5;
                }

                input[type="submit"],
                .spin_btn {
                padding: 10px 20px;
                font-size: 16px;
                background-color: #007bff;
                color: #fff;
                border: none;
                cursor: pointer;
                }

                a {
                color: #007bff;
                }

                .container {
                    display: flex;
                    justify-content: space-around;
                    align-items: center;
                    height: 15vh;
                }

                .sphere.red {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    animation: pulse_r 2s ease-in-out infinite;
                    background-color: rgba(255, 50, 50, 0.7); /* 赤い球体 */
                    box-shadow: 0 0 20px rgba(255, 0, 0, 0.8); /* 輝きの影 */
                }

                .sphere.green {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    animation: pulse_g 2s ease-in-out infinite;
                    background-color: rgba(50, 255, 50, 0.7); /* 緑の球体 */
                    box-shadow: 0 0 20px rgba(0, 255, 0, 0.8); /* 輝きの影 */
                }

                .sphere.blue {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    animation: pulse_b 2s ease-in-out infinite;
                    background-color: rgba(50, 50, 255, 0.7); /* 青い球体 */
                    box-shadow: 0 0 20px rgba(0, 0, 255, 0.8); /* 輝きの影 */
                }

                .sphere.redoff {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    background-color: rgba(50, 0, 0, 0.7); /* 赤い球体 */
                    box-shadow: 0 0 20px rgba(255, 0, 0, 0.0); /* 輝きの影 */
                }

                .sphere.greenoff {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    background-color: rgba(0, 50, 0, 0.7); /* 緑の球体 */
                    box-shadow: 0 0 20px rgba(0, 255, 0, 0.0); /* 輝きの影 */
                }

                .sphere.blueoff {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    background-color: rgba(0, 0, 50, 0.7); /* 青い球体 */
                    box-shadow: 0 0 20px rgba(0, 0, 255, 0.0); /* 輝きの影 */
                }

                @keyframes pulse_r {
                    0% {
                        box-shadow: 0 0 20px rgba(255, 0, 0, 0.3);
                    }
                    50% {
                        box-shadow: 0 0 30px rgba(255, 0, 0, 1.0); /* 輝きの影を増加させる */
                    }
                    100% {
                        box-shadow: 0 0 20px rgba(255, 0, 0, 0.3);
                    }
                }

                @keyframes pulse_g {
                    0% {
                        box-shadow: 0 0 20px rgba(0, 255, 0, 0.3);
                    }
                    50% {
                        box-shadow: 0 0 30px rgba(0, 255, 0, 1.0); /* 輝きの影を増加させる */
                    }
                    100% {
                        box-shadow: 0 0 20px rgba(0, 255, 0, 0.3);
                    }
                }

                @keyframes pulse_b {
                    0% {
                        box-shadow: 0 0 20px rgba(0, 0, 255, 0.3);
                    }
                    50% {
                        box-shadow: 0 0 30px rgba(0, 0, 255, 1.0); /* 輝きの影を増加させる */
                    }
                    100% {
                        box-shadow: 0 0 20px rgba(0, 0, 255, 0.3);
                    }
                }
                </style>
            </head>
            <body>
                <div class="wrapper">
                    <h1>
                        <?php
                            if($hit == 0){
                                echo "<span class=\"fortless\">スロット[Fortless]</span>";
                            }
                            else{
                                echo "<span class=\"gaming_font\">スロット[Fortless]</span>";
                            }
                        ?>
                    </h1>
                    <form action="slot_top.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                    <hr>
                    <?php
                        if($situation == 0) {
                            echo "<h2>通常</h2>";
                            echo "<br>";
                        }
                        if($situation == 1) {
			                $g = 5 - $count;
                            echo "<h2><span class=\"gaming\"><b>レギュラーボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 2) {
			                $g = 10 - $count;
                            echo "<h2><span class=\"gaming\"><b>ビッグボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 3) {
                            $g = 20 - $count;
                            echo "<h2><span class=\"gaming\"><b>ハイパーボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 4) {
			                $g = 10 - $count;
                            echo "<h2><span class=\"metal_darkpurple\"><b>Curse Zone</b></span></h2>";
                            echo "<span class=\"hot\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 5) {
                            echo "<h2><span class=\"metal_red\"><b>NEXT >>> CZ Judge</b></span></h2>";
                            echo "<span class=\"cold\"><b>成功確率 : ".$step."0%</b></span>";
                        }
                        if($situation == 6) {
			                $g = 300 - $count;
                            echo "<h2><span class=\"rainbowanimation\"><b>Curse RUSH</b></span></h2>";
                        }
                        if($situation == 7) {
			                $g = 500 - $count;
                            echo "<h2>通常 <span class=\"cold\"><b>Curse RUSH直撃確率3倍中！</b></span></h2>";
                            echo "<span class=\"cold\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 8) {
                            echo "<h2><span class=\"metal_red\"><b>NEXT >>> CZ Judge</b></span></h2>";
                            echo "<span class=\"cold\"><b>成功確率 : ".$step."0%</b></span>";
                        }
                        if($situation == 9) {
                            echo "<h2><span class=\"metal_void\"><b>Void Zone</b></span></h2>";
                            echo "<span class=\"cold\"><b>継続確率 : 80%OVER</b></span>";
                        }
                        if($situation == 10) {
                            $g = 5 - $count;
                            echo "<h2><span class=\"gaming_font\"><b>Heaven Zone</b></span></h2>";
                            echo "<span class=\"cold\"><b>継続確率 : 90%OVER</b></span><br>";
                            echo "<span class=\"gold\"><b>残 : ". $g ."G</b></span>";
                        }

                        if($art >= 1){
                            if($situation == 6){
                                echo "<br><span class=\"rainbowanimation\"><b>残 : ". $art ."G</b></span>";
                            }
                            else{
                                echo "<br><strike><font color=\"#999999\"><b>残 : ". $art ."G</b></font></strike> <span class=\"rainbowanimation\"><b>STOP</b></span>";
                            }
                        }

                        if($role == "GPlus10") {  
                            echo "<span class=\"gold\"><b> +10G</b></span>"; 
                        }
                        if($role == "GPlus20") {  
                            echo "<span class=\"gold\"><b> +20G</b></span>"; 
                        }
                        if($role == "GPlus30") {  
                            echo "<span class=\"gold\"><b> +30G</b></span>"; 
                        }
                        if($role == "GPlus50") {  
                            echo "<span class=\"gold\"><b> +50G</b></span>"; 
                        }
                        if($role == "GPlus100") {  
                            echo "<span class=\"gaming_font\"><b> +100G</b></span>"; 
                        }
                        if($role == "GPlus200") {  
                            echo "<span class=\"gaming_font\"><b> +200G</b></span>"; 
                        }
                        if($role == "HGPlus30") {  
                            echo "<span class=\"gold\"><b> +30G</b></span>"; 
                        }
                        if($role == "HGPlus50") {  
                            echo "<span class=\"gold\"><b> +50G</b></span>"; 
                        }
                        if($role == "HGPlus100") {  
                            echo "<span class=\"gaming_font\"><b> +100G</b></span>"; 
                        }
                        if($role == "HGPlus200") {  
                            echo "<span class=\"gaming_font\"><b> +200G</b></span>"; 
                        }
                        if($role == "HGPlus300") {  
                            echo "<span class=\"gaming_font\"><b> +300G</b></span>"; 
                        }
                        if($role == "HGPlus500") {  
                            echo "<span class=\"gaming_font\"><b> +500G</b></span>"; 
                        }

                        if($situation == 4 || $situation == 5) {
                            if($step >= 10){
                                echo "<h3><span class=\"gaming_font\"><b>STEP Lv.MAX</b></span></h3>";
                            }
                            elseif($step >= 8){
                                echo "<h3><font color=\"#aa44aa\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 6){
                                echo "<h3><font color=\"#cc3333\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 4){
                                echo "<h3><font color=\"#22bb22\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 2){
                                echo "<h3><font color=\"#3333cc\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            else{
                                echo "<h3><font color=\"#333333\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                        }
                    ?>
                    <div class="container">
                        <div class="sphere red"></div>
                        <div class="sphere greenoff"></div>
                        <div class="sphere blue"></div>
                    </div>
                    <!-- <div class="container">
                        <div class="sphere redoff"></div>
                        <div class="sphere greenoff"></div>
                        <div class="sphere blueoff"></div>
                    </div> -->
                    <table border="1">
                        <tr>
                            <th>紅珠</th>
                            <th>翠珠</th>
                            <th>蒼珠</th>
                        </tr>
                    </table>
                    <br>
                    <table border="1">  
                        <tr>
                            <th>
                                <?php
                                if($hit == 0){
                                    echo "ボーナス or CZ間 回転数";
                                }
                                else{
                                    echo "<span class=\"gaming_font\">ボーナス or CZ間 回転数</span>";
                                }
                                ?>
                            </th>
                            <?php
                            if($art >= 1){
                                echo "<th>";
                                if($hit == 0){
                                    echo "総獲得";
                                }
                                else{
                                    echo "<span class=\"gaming_font\">総獲得</span>";
                                }
                                echo "</th>";
                            }
                            ?>
                        </tr>
                        <tr>
                            <td><?php echo $count ?></td>
                            <?php
                            if($art >= 1){
                                echo "<td>".number_format($get)." N</td>";
                            }
                            ?>
                        </tr>
                    </table>
                    <p>1回 150,000N</p>
                    <form action="slot.php" method="post">
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="SPIN" class="spin_btn">
                    </form>
                    <br>
                    <?php
                    if($role == "None") { 
                        echo "<font color=\"#000000\">ハズレ</font><br>"; 
                    }
                    if($role == "Bell") { 
                        echo "<font color=\"#119999\">ベル</font><br>"; 
                        echo "<font color=\"#11ff11\">+300,000 N</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+1 CZP</span>";
                    }
                    if($role == "Replay") { 
                        echo "<font color=\"#1111ff\">リプレイ</font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+1 CZP</span>";
                    }
                    if($role == "10CZP") { 
                        echo "<font color=\"#ff3333\">CZPリプレイ 10</font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+10 CZP</span>";
                    }
                    if($role == "100CZP") { 
                        echo "<font color=\"#ff3333\">CZPリプレイ 100</font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+100 CZP</span>";
                    }
                    if($role == "300CZP") { 
                        echo "<font color=\"#ff3333\"><b>CZPリプレイ 300</b></font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+300 CZP</span>";
                    }
                    if($role == "500CZP") { 
                        echo "<font color=\"#ff3333\"><b>CZPリプレイ 500</b></font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+500 CZP</span>";
                    }
                    if($role == "Bonus") {  
                        echo "<span class=\"gaming\"><b>ボーナス当選</b></span><br>"; 
                        echo $log;
                    }
                    if($role == "B_Bell10") { 
                        echo "<font color=\"#11bbbb\"><b>10CZP ボーナスベル</b></font><br>"; 
                        echo "<font color=\"#11ff11\">+600,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+1 fpt</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+10 CZP</span>";
                    }
                    if($role == "B_Bell50") { 
                        echo "<font color=\"#11bbbb\"><b>50CZP ボーナスベル</b></font><br>"; 
                        echo "<font color=\"#11ff11\">+600,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+1 fpt</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+50 CZP</span>";
                    }
                    if($role == "B_Bell100") { 
                        echo "<font color=\"#11bbbb\"><b>100CZP ボーナスベル</b></font><br>"; 
                        echo "<font color=\"#11ff11\">+600,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+1 fpt</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+100 CZP</span>";
                    }
                    if($role == "B_Bell500") { 
                        echo "<font color=\"#11bbbb\"><b>500CZP ボーナスベル</b></font><br>"; 
                        echo "<font color=\"#11ff11\">+600,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+1 fpt</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+500 CZP</span>";
                    }
                    if($role == "B_Bell1000") { 
                        echo "<font color=\"#11bbbb\"><b>1,000CZP ボーナスベル</b></font><br>"; 
                        echo "<font color=\"#11ff11\">+600,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+1 fpt</font><br>"; 
                        echo "<span class=\"metal_darkpurple\">+1,000 CZP</span>";
                    }
                    if($role == "CZ_None") { 
                        echo "<span class=\"hot\">ハズレ</span><br>"; 
                    }
                    if($role == "Step1") { 
                        echo "<span class=\"metal_purple\">+1 STEP</span><br>"; 
                    }
                    if($role == "Step2") { 
                        echo "<span class=\"metal_purple\">+2 STEP</span><br>"; 
                    }
                    if($role == "Step3") { 
                        echo "<span class=\"metal_purple\">+3 STEP</span><br>"; 
                    }
                    if($role == "Step10") { 
                        echo "<span class=\"gaming_font\">+MAX STEP</span><br>"; 
                    }
                    if($role == "JudgeNone") { 
                        echo "<span class=\"cold\">Curse Zone 失敗...</span>"; 
                    }
                    if($role == "JudgeHit") { 
                        echo "<span class=\"gaming\"><b>Curse Zone 成功!</b></span><br>"; 
                        echo "<span class=\"gaming\"><b>Curse RUSH 突入!</b></span>"; 
                    }
                    if($role == "ART" && $situation == 6) {  
                        echo "<span class=\"gaming\"><b>Curse RUSH 突入!</b></span>"; 
                    }
                    if($role == "ART" && $situation != 6) {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +200G</b></span>"; 
                    }
                    if($role == "JudgeVoid") { 
                        echo "<span class=\"gaming\">Void Zone 突入</span>"; 
                    }
                    if($role == "JudgeHeaven") { 
                        echo "<span class=\"gaming\">Heaven Zone 突入</span>"; 
                    }
                    if($role == "VoidEND") {  
                        echo "<span class=\"cold\"><b>Void Zone END...</b></span>"; 
                    }
                    if($role == "GPlus10") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +10G</b></span>"; 
                    }
                    if($role == "GPlus20") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +20G</b></span>"; 
                    }
                    if($role == "GPlus30") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +30G</b></span>"; 
                    }
                    if($role == "GPlus50") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +50G</b></span>"; 
                    }
                    if($role == "GPlus100") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +100G</b></span>"; 
                    }
                    if($role == "GPlus200") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +200G</b></span>"; 
                    }
                    if($role == "HeavenNone") { 
                        echo "<span class=\"cold\">ハズレ</span><br>"; 
                    }
                    if($role == "HGPlus30") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +30G</b></span>"; 
                    }
                    if($role == "HGPlus50") {  
                        echo "<span class=\"gold\"><b>Curse RUSH +50G</b></span>"; 
                    }
                    if($role == "HGPlus100") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +100G</b></span>"; 
                    }
                    if($role == "HGPlus200") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +200G</b></span>"; 
                    }
                    if($role == "HGPlus300") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +300G</b></span>"; 
                    }
                    if($role == "HGPlus500") {  
                        echo "<span class=\"gaming\"><b>Curse RUSH +500G</b></span>"; 
                    }
                    ?>

                    <hr>
            <a href="../mypage.php?session=<?php echo $session; ?>">
            マイページへ
            </a>
            </div>
        </body>
        </html>

        <?php
        if($hit >= 1) {
            $result_list = [
                '1' => 10,
                '2' => 20,
                '3' => 30,
                '4' => 20,
                '5' => 20,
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
            
            $url = 'slot_staging.php?session='.$session.'&staging='.$staging;
            header('Location: '.$url);
        }
    }

    else if($cnt > 1)
    {
        echo $count;
        echo $mcid;
        echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
        $_SESSION = array();
        @session_destroy();

        if (isset($_COOKIE["PHPSESSID"])) {
        setcookie("PHPSESSID", '', time() - 1800, '/');
        }

        session_start();   
        
        date_default_timezone_set('Asia/Tokyo');
        ini_set('display_errors',1);

        $session = session_id();

        $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', $session);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }
    else if(isset($_GET["session"]))
    {
        echo "セッションが期限切れです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }
    else
    {
        echo "不明なエラーです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }

    $pdo  = null;
?>