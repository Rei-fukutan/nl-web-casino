<?php
    include '../function/function.php'; 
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
            $carat= htmlspecialchars($row['carat']); 
            $fpt= htmlspecialchars($row['fpt']); 
            $set_trophy= $row['set_trophy'];   
            $name_span= htmlspecialchars($row['name_span']); 
            $vippt= htmlspecialchars($row['vippt']); 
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
            $staging= htmlspecialchars($row['staging']);
            $bonus_cnt= htmlspecialchars($row['bonus_cnt']);
            $spin_cnt= htmlspecialchars($row['spin_cnt']);
        }  

        if (isset($_GET["modeUpdate"]))
        {
            if($mode == 0)
            {
                $mode = 1;
            }
            else if($mode == 1)
            {
                $mode = 2;
            }
            else if($mode == 2)
            {
                $mode = 3;
            }
            else if($mode == 3)
            {
                $mode = 0;
            }

            $sql = "UPDATE t_slot_v SET mode = :mode WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mode', $mode);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }

        if (isset($_GET["cntReset"]))
        {
            $sql = "UPDATE t_slot_v SET bonus_cnt = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_slot_v SET spin_cnt = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $bonus_cnt = 0;
            $spin_cnt = 0;

            echo "カチカチくんをリセットしました。<hr>";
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
                <title>スロット[Re] トップ</title>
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
    </style>
            </head>
            <?php 
            if($hit == 0){

            ?>
            <body>
                <div class="wrapper">
                    <h1><span class="metal_red">スロット[Re・虚]</span></h1>
                    <form action="slot_top_v.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#66bbff"><b>所持カラット : <?php echo number_format($carat); ?> C</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                    <br>
                    <?php
                    if($role == "None") { 
                        echo "<font color=\"#000000\">ハズレ</font><br>"; 
                    }
                    if($role == "Bell") { 
                        echo "<font color=\"#119999\">ベル</font><br>"; 
                        echo "<font color=\"#66bbff\">+600,000 C</font>"; 
                    }
                    if($role == "Replay") { 
                        echo "<font color=\"#1111ff\">リプレイ</font><br>"; 
                        echo "<font color=\"#1111ff\">1 more</font>"; 
                    }
                    if($role == "Melon") { 
                        echo "<font color=\"#11ff11\">スイカ</font><br>"; 
                        echo "<font color=\"#66bbff\">+600,000 C</font>"; 
                    }
                    if($role == "Cherry") { 
                        echo "<font color=\"#ff1111\">チェリー</font><br>"; 
                        echo "<font color=\"#66bbff\">+400,000 C</font>"; 
                    }
                    if($role == "B_Bell") { 
                        echo "<font color=\"#11ffff\">ボーナスベル</font><br>"; 
                        echo "<font color=\"#66bbff\">+1,500,000 C</font><br>"; 
                    }
                    if($role == "B_Void") { 
                        echo "<span class=\"gaming\">+Voidボーナス 昇格</span>"; 
                    }
                    if($role == "B_GPlus") { 
                        echo "<span class=\"gaming\">+10G</span>"; 
                    }
                    ?>
                    <br>
                    <hr>
                    <?php
                        if($situation == 1) {
			                $g = 30 - $count;
                            echo "<h2><span class=\"cold\"><b>リプレイ確変中</b></span></h2>";
                            echo "<span class=\"cold\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 2) {
			                $g = 5 - $count;
                            echo "<h2><span class=\"hot\"><b>CZ : 5G以内に規定役を引け！</b></span></h2>";
                            echo "<span class=\"hot\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 3) {
                            echo "<h2><span class=\"rainbowanimation\"><b>リプレイ確変中</b></span></h2>";
                            echo "<span class=\"rainbowanimation\"><b>残 : ∞G</b></span>";
                        }
                        if($situation == 4) {
			                $g = 10 - $count;
                            echo "<h2><span class=\"gaming\"><b>レギュラーボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 5) {
			                $g = 22 - $count;
                            echo "<h2><span class=\"gaming\"><b>リーフィンドーボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 6) {
			                $g = 18 - $count;
                            echo "<h2><span class=\"gaming\"><b>ダストロックボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 7) {
			                $g = 14 - $count;
                            echo "<h2><span class=\"gaming\"><b>書物の怨念ボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 8) {
			                $g = 100 - $count;
                            echo "<h2><span class=\"gaming\"><b>Voidボーナス</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }

                    ?>
                    <table border="1">  
                        <tr>
                            <th>回転数</th>
                        </tr>
                        <tr>
                            <td><?php echo $count ?></td>
                        </tr>
                    </table>
                    <p>1回 300,000C</p>
                    <form action="slot_v.php" method="post">
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="SPIN" class="spin_btn">
                    </form>
            
                    <hr>
                    <h3>演出頻度変更</h3>
                    <table border="1">
                        <tr>
                            <?php 
                            if($mode == 0) {
                                ?>
                                <th><font color=#000000>多</th>
                                <form action="slot_top_v.php" method="get">
                                <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                <th><input type="submit" name="modeUpdate" value="変更"></th>
                                </form>
                                </tr>
                                </table>
                                <p>演出が頻繁に発生するので、どこで当たるか分からない！？<br>
                                常にワクワクしたい人におすすめです！</p>
                                <?php
                            }
                            if($mode == 1) {
                                ?>
                                <th><font color=#5555ff>中</th>
                                <form action="slot_top_v.php" method="get">
                                <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                <th><input type="submit" name="modeUpdate" value="変更"></th>
                                </form>
                                </tr>
                                </table>
                                <p>程よい演出頻度で、演出色に応じてドキドキできるモードです。<br>
                                演出色を見てドキドキしたい人におすすめです！</p>
                                <?php
                            }
                            if($mode == 2) {
                                ?>
                                <th><font color=#55ff55>少</th>
                                <form action="slot_top_v.php" method="get">
                                <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                <th><input type="submit" name="modeUpdate" value="変更"></th>
                                </form>
                                </tr>
                                </table>
                                <p>演出が発生したら小チャンス！？<br>
                                ここぞという時に集中したい人におすすめです！</p>
                                <?php
                            }
                            if($mode == 3) {
                                ?>
                                <th><font color=#ff5555>極少</th>
                                <form action="slot_top_v.php" method="get">
                                <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                <th><input type="submit" name="modeUpdate" value="変更"></th>
                                </form>
                                </tr>
                                </table>
                                <p>演出発生で大チャンス！！<br>
                                ハズレ煽りを無くしたい人におすすめです！</p>
                                <?php
                            }
                            ?>
                        </tr>
                    </table>
                    <hr>
                    <h3>カチカチくん</h3>
                    <table border="1">
                        <tr>
                            <th>ボーナス回数</th>
                            <th>通常時SPIN回数</th>
                            <th>ボーナス合算</th>
                            <th>リセット</th>
                        </tr>
                        <tr>
                            <td>
                                <?php
                                    if(permissionCheck($mcid,"re_cntmemory",$pdo) == 1){
                                        echo $bonus_cnt." 回";
                                    }
                                    else{
                                        echo "??? 回";
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(permissionCheck($mcid,"re_cntmemory",$pdo) == 1){
                                        echo $spin_cnt." 回";
                                    }
                                    else{
                                        echo "??? 回";
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(permissionCheck($mcid,"re_cntmemory",$pdo) == 1){
                                        if($bonus_cnt == 0){
                                            echo "0 / ".$spin_cnt.".0";
                                        }
                                        else{
                                            $bonus_mag = $spin_cnt/$bonus_cnt;
                                            echo "1 / ".sprintf('%.1f', $bonus_mag);;
                                        }
                                    }
                                    else{
                                        echo "??? / ???";
                                    }
                                ?>
                            </td>
                            <td>
                                <form action="slot_top_v.php" method="get">
                                <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                <input type="submit" name="cntReset" value="リセット">
                                </form>
                            </td>
                        </tr>
                    </table>
                    <?php
                        if(permissionCheck($mcid,"re_cntmemory",$pdo) == 0){
                            echo "<font color=\"#990000\">この機能を使うにはVIP SHOPで \"スロット[Re]カチカチくん\" を購入する必要があります。</font>";
                        }
                    ?>
                    <hr>
                    <h3>確定SPIN</h3>
                        <?php
                        if($situation == 0) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="Bonus">
                                <input type="submit" value="ボーナス確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 1) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="Bonus">
                                <input type="submit" value="ボーナス確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 2) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="Inf">
                                <input type="submit" value="リプレイ確変確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 3) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="Bonus">
                                <input type="submit" value="ボーナス確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 4) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="B_Void">
                                <input type="submit" value="Void確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 5) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="B_Void">
                                <input type="submit" value="Void確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 6) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="B_Void">
                                <input type="submit" value="Void確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 7) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="B_Void">
                                <input type="submit" value="Void確定" class="spin_btn">
                            </form>
                            <?php
                        }
                        if($situation == 8) {
                            ?>
                            <form action="slot_v.php" method="post">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="role_select" value="B_GPlus">
                                <input type="submit" value="+10G上乗せ確定" class="spin_btn">
                            </form>
                            <?php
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
        }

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
            
            $url = 'slot_staging_v.php?session='.$session.'&staging='.$staging;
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