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
                <title>VIP SHOP</title>
            </head>
            <body>
                <h1><span class="vip">VIP SHOP</span></h1>
                <td><a href="../mypage.php?session=<?php echo $session; ?>">マイページ</a></td>
                <hr>
                <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                <br>
                <br>
                <hr>
                <h3>購入</h3>
                <table border="1">  
                    <tr>
                        <th>カテゴリー</th>
                        <th>詳細</th>
                        <th>値段</th>
                        <th>条件</th>
                        <th>購入</th>
                    </tr>
                
                <?php
                    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $trophy_100000= htmlspecialchars($row['trophy_100000']);
                        $trophy_100001= htmlspecialchars($row['trophy_100001']);
                        $trophy_100002= htmlspecialchars($row['trophy_100002']);
                        $trophy_100003= htmlspecialchars($row['trophy_100003']);
                        $trophy_200000= htmlspecialchars($row['trophy_200000']);
                        $trophy_200001= htmlspecialchars($row['trophy_200001']);
                        $trophy_200002= htmlspecialchars($row['trophy_200002']);
                        $trophy_200003= htmlspecialchars($row['trophy_200003']);
                        $trophy_300000= htmlspecialchars($row['trophy_300000']);
                        $trophy_300001= htmlspecialchars($row['trophy_300001']);
                        $trophy_300002= htmlspecialchars($row['trophy_300002']);
                        $trophy_300003= htmlspecialchars($row['trophy_300003']);
                        $trophy_400000= htmlspecialchars($row['trophy_400000']);
                        $trophy_400001= htmlspecialchars($row['trophy_400001']);
                        $trophy_400002= htmlspecialchars($row['trophy_400002']);
                        $trophy_400003= htmlspecialchars($row['trophy_400003']);
                        $trophy_500000= htmlspecialchars($row['trophy_500000']);
                        $trophy_500001= htmlspecialchars($row['trophy_500001']);
                        $trophy_500002= htmlspecialchars($row['trophy_500002']);
                        $trophy_500003= htmlspecialchars($row['trophy_500003']);
                        $trophy_600000= htmlspecialchars($row['trophy_600000']);
                        $trophy_600001= htmlspecialchars($row['trophy_600001']);
                        $trophy_600002= htmlspecialchars($row['trophy_600002']);
                        $trophy_600003= htmlspecialchars($row['trophy_600003']);
                        $trophy_700000= htmlspecialchars($row['trophy_700000']);
                        $trophy_700001= htmlspecialchars($row['trophy_700001']);
                        $trophy_700002= htmlspecialchars($row['trophy_700002']);
                        $trophy_700003= htmlspecialchars($row['trophy_700003']);
                        $trophy_800000= htmlspecialchars($row['trophy_800000']);
                        $trophy_800001= htmlspecialchars($row['trophy_800001']);
                        $trophy_800002= htmlspecialchars($row['trophy_800002']);
                        $trophy_800003= htmlspecialchars($row['trophy_800003']);
                        $trophy_900000= htmlspecialchars($row['trophy_900000']);
                        $trophy_900001= htmlspecialchars($row['trophy_900001']);
                        $trophy_900002= htmlspecialchars($row['trophy_900002']);
                        $trophy_900003= htmlspecialchars($row['trophy_900003']);
                    }

                    $sql = "SELECT * FROM t_namespan WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $namespan_00= htmlspecialchars($row['namespan_00']);
                        $namespan_01= htmlspecialchars($row['namespan_01']);
                        $namespan_02= htmlspecialchars($row['namespan_02']);
                        $namespan_03= htmlspecialchars($row['namespan_03']);
                        $namespan_04= htmlspecialchars($row['namespan_04']);
                        $namespan_05= htmlspecialchars($row['namespan_05']);
                        $namespan_06= htmlspecialchars($row['namespan_06']);
                        $namespan_07= htmlspecialchars($row['namespan_07']);
                        $namespan_08= htmlspecialchars($row['namespan_08']);
                        $namespan_09= htmlspecialchars($row['namespan_09']);
                        $namespan_10= htmlspecialchars($row['namespan_10']);
                    }

                    $sql = "SELECT * FROM t_permission WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $permission_vip= htmlspecialchars($row['vip']);
                        $permission_premium= htmlspecialchars($row['premium']);
                        $permission_re= htmlspecialchars($row['re_v']);
                        $permission_roar= htmlspecialchars($row['roar_v']);
                        $permission_curse= htmlspecialchars($row['curse_v']);
                        $permission_re_cntmemory= htmlspecialchars($row['re_cntmemory']);
                    }

                    if($namespan_01 == 0)
                    {
                        ?>
                        <tr>
                            <td>名前色</td>
                            <td><b><span class="vip"><?php echo $mcid; ?></span></b></td>
                            <td>500 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="namespan_01"></dd>
                                <dd><input type="hidden" name="info" value="VIP"></dd>
                                <dd><input type="hidden" name="value" value="-500"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>
                        <?php
                    }
                    if($namespan_02 == 0)
                    {
                        ?>
                        <tr>
                            <td>名前色</td>
                            <td><b><span class="gold"><?php echo $mcid; ?></span></b></td>
                            <td>5,000 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="namespan_02"></dd>
                                <dd><input type="hidden" name="info" value="gold"></dd>
                                <dd><input type="hidden" name="value" value="-5000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>
                        <?php
                    }
                    if($namespan_03 == 0)
                    {
                        ?>
                        <tr>
                            <td>名前色</td>
                            <td><b><span class="gaming_font"><?php echo $mcid; ?></span></b></td>
                            <td>10,000 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="namespan_03"></dd>
                                <dd><input type="hidden" name="info" value="gaming_font"></dd>
                                <dd><input type="hidden" name="value" value="-10000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>
                        <?php
                    }

                    if($trophy_900001 == 0)
                    {
                        ?>
                        <tr>
                            <td>称号</td>
                            <td><b><span class="vip">VIP</span></b></td>
                            <td>500 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="trophy_900001"></dd>
                                <dd><input type="hidden" name="info" value="VIP"></dd>
                                <dd><input type="hidden" name="value" value="-500"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_900002 == 0)
                    {
                        ?>
                        <tr>
                            <td>称号</td>
                            <td><b><span class="gold">Premium</span></b></td>
                            <td>5,000 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="trophy_900002"></dd>
                                <dd><input type="hidden" name="info" value="Premium"></dd>
                                <dd><input type="hidden" name="value" value="-5000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_900003 == 0)
                    {
                        ?>
                        <tr>
                            <td>称号</td>
                            <td><b><span class="gaming_font">諭吉の一撃</span></b></td>
                            <td>10,000 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="trophy_900003"></dd>
                                <dd><input type="hidden" name="info" value="諭吉の一撃"></dd>
                                <dd><input type="hidden" name="value" value="-10000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($permission_re_cntmemory == 0)
                    {
                        ?>
                        <tr>
                            <td>拡張機能</td>
                            <td><span class="metal_red">スロット[Re]カチカチくん</span></td>
                            <td>1,000 VIPpt</td>
                            <td>-</td>
                            <form action="vipshop_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="buy_content" value="re_cntmemory"></dd>
                                <dd><input type="hidden" name="info" value="スロット[Re]カチカチくん"></dd>
                                <dd><input type="hidden" name="value" value="-1000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    ?>
                </table>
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

    else if(isset($_POST["mcid"]))
    {
        echo "IDとパスワードが一致しません。<br>自動で画面が切り替わります。";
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