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

    $count = 0;

    if (isset($_GET["session"]))
    {
        $session = $_GET["session"]; 

        $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $count = $all->fetchColumn();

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
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
        }   
    }

    if($count == 1)
    {
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>宝くじ トップ</title>
            </head>
            <body>
                    <h1><span class="cute">宝くじ</span></h1>
                    <form action="lottery_top.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <p><b>概要</b><br>
                    5000口以上購入が行われたら、一定期間後に当選抽選を行います。<br>
                    また、5001口以降は購入される度に還元率が同じになるように、<br>
                    当選金額が自動で変動します。<br>
                    </p>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                        <?php

                        $sql = "SELECT COUNT(*) FROM t_lottery";
                        $all = $pdo->query($sql);
                        $cnt_sum = $all->fetchColumn();

                        ?>
                    <br>
                    <hr>
                    <b><u>現在の購入数 : <?php echo $cnt_sum; ?>口</u></b>
                    <table border="1">  
                        <tr>
                            <th>配当</th>
                            <th>当選数</th>
                            <th>現在の当選金額</th>
                        </tr>
                        <tr>
                            <td>1等</td>
                            <td>1口</td>
                            <td>
                            <?php 
                            if($cnt_sum <= 5000) {
                                echo number_format(150000000);
                            }
                            else if($cnt_sum > 5000) {
                                echo number_format(150000000 + (($cnt_sum-5000) * 30000));
                            }
                            ?>
                            N</td>
                        </tr>
                        <tr>
                            <td>2等</td>
                            <td>5口</td>
                            <td>
                            <?php 
                            if($cnt_sum <= 5000) {
                                echo number_format(25000000);
                            }
                            else if($cnt_sum > 5000) {
                                echo number_format(25000000 + (($cnt_sum-5000) * 5000));
                            }
                            ?>
                            N</td>
                        </tr>
                        <tr>
                            <td>3等</td>
                            <td>10口</td>
                            <td>
                            <?php 
                            if($cnt_sum <= 5000) {
                                echo number_format(15000000);
                            }
                            else if($cnt_sum > 5000) {
                                echo number_format(15000000 + (($cnt_sum-5000) * 1500));
                            }
                            ?>
                            N</td>
                        </tr>
                    </table>
                    <form action="loading.php" method="post">
                        <dd><input type="hidden" value="1" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="1口購入 100,000N">
                    </form>
                    <form action="loading.php" method="post">
                        <dd><input type="hidden" value="10" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="10口購入 1,000,000N">
                    </form>
                    <form action="loading.php" method="post">
                        <dd><input type="hidden" value="100" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="100口購入 10,000,000N">
                    </form>
                    <form action="loading.php" method="post">
                        <dd><input type="hidden" value="1000" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="1000口購入 100,000,000N">
                    </form>
                    <?php
                        $sql = "SELECT COUNT(mcid = '$mcid' OR NULL) FROM t_lottery";
                        $all = $pdo->query($sql);
                        $cnt = $all->fetchColumn();

                        echo "<h4>$mcid 様の購入口数 : $cnt 口</h4>";
                    ?>
                    
                    
                    
            
                    <hr>
            <a href="../mypage.php?session=<?php echo $session; ?>">
            マイページへ
            </a>
        </body>
        </html>

        <?php
    }

    else if($count > 1)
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

        try{
            $pdo = new PDO('sqlite:user.db');
        }catch(PDOException $e){
            die('DB Error');
        }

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