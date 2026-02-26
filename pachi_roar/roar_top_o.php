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

        $sql = "SELECT * FROM t_roar_o WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mode= htmlspecialchars($row['mode']);
            $situation= htmlspecialchars($row['situation']);
            $count= htmlspecialchars($row['count']);
            $role= htmlspecialchars($row['role']);
            $get= htmlspecialchars($row['get']);
            $hit= htmlspecialchars($row['hit']);
            $rt= htmlspecialchars($row['rt']);
            $staging= htmlspecialchars($row['staging']);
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

            $sql = "UPDATE t_roar_o SET mode = :mode WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mode', $mode);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }
    }

    if($cnt == 1)
    {
        if($hit == 0) {
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>チャンパチ[ロアー・絶] トップ</title>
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
            <body>
                <div class="wrapper">
                    <h1><span class="roar">チャンパチ[ロアー・絶]</span></h1>
                    <form action="roar_top_o.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                    <br>
                    <?php
                    if($role == "None") { 
                        echo "<font color=\"#000000\">ハズレ</font><br>"; 
                    }
                    if($role == "Spin") { 
                        echo "<font color=\"#1111ff\">Spin</font><br>"; 
                        echo "<font class=\"flash\">1 more</font>"; 
                    }
                    if($role == "SpinNone") { 
                        echo "<font color=\"#1111ff\">ハズレ</font><br>"; 
                    }
                    if($role == "Reward") { 
                        echo "<font color=\"#11ffff\">FEVER ROUND.$count</font><br>"; 
                        echo "<font color=\"#11ff11\">+21,000,000 N</font><br>"; 
                        echo "<font color=\"#BE3232\">+10 fpt</font>"; 
                    }
                    if($role == "Miss") { 
                        echo "<font color=\"#ff11ff\">残念... RUSH CHALLENGE失敗...</font><br>"; 
                    }
                    if($role == "RUSH") { 
                        echo "<span class=\"gaming\">RUSH獲得！！</span>"; 
                    }
                    if($role == "RushNone") { 
                        echo "<span class=\"rainbowanimation\">ハズレ</span><br>"; 
                    }
                    ?>
                    <br>
                    <hr>
                    <?php
                        if($situation == 0) {
                            echo "<h2><b>通常時</b></h2>";
                            echo "<b>通常</b>";
                        }
                        if($situation == 1) {
                            echo "<h2><b>通常時</b></h2>";
                            echo "<b>SPIN発生！</b>";
                        }
                        if($situation == 2) {
			                $g = 3 - $count;
                            echo "<h2><span class=\"gaming\"><b>FEVER ROUND.$count</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."R</b></span>";
                        }
                        if($situation == 3) {
                            echo "<h2><span class=\"hot\"><b>RUSH CHALLENGE</b></span></h2>";
                            echo "<span class=\"hot\"><b>成功期待度 : 59%</b></span>";
                        }
                        if($situation == 4) {
			                $g = 10 - $count;
                            echo "<h2><span class=\"gaming\"><b>SPECIAL FEVER ROUND.$count</b></span></h2>";
                            echo "<span class=\"rainbow_font\"><b>残 : ". $g ."G</b></span>";
                        }
                        if($situation == 5) {
                            echo "<h2><span class=\"cold\"><b>SPIN ASSIST 発動中 / 消費ネバー0</b></span></h2>";
                            echo "<span class=\"cold\"><b>残 : ". $rt ."G</b></span>";
                        }
                        if($situation == 6) {
                            echo "<h2><span class=\"rainbowanimation\"><b>SPIN ASSIST 発動中 / 当選確変中 / 消費ネバー0</b></span></h2>";
                            echo "<span class=\"rainbowanimation\"><b>残 : ". $rt ."G</b></span>";
                        }

                    ?>
                    <table border="1">  
                        <tr>
                            <th>回転数</th>
                            <?php
                            if($situation >= 2) {
                                echo "<th>総獲得</th>";
                            }
                            ?>
                        </tr>
                        <tr>
                            <td><?php echo $count ?></td>
                            <?php
                            if($situation >= 2) {
                                echo "<td>".number_format($get)." N</td>";
                            }
                            ?>
                        </tr>
                    </table>
                    <p>1回 1,000,000N</p>
                    <form action="play_o.php" method="post">
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="PLAY" class="spin_btn">
                    </form>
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
            $url = 'staging_o.php?session='.$session.'&staging='.$staging;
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