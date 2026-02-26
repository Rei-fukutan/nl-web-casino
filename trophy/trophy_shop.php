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
            $set_trophy= $row['set_trophy'];   
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
            $vippt= htmlspecialchars($row['vippt']); 
            $fpt= htmlspecialchars($row['fpt']); 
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
                <title>称号SHOP</title>
            </head>
            <body>
                <h1>称号SHOP</h1>
                <td><a href="../mypage.php?session=<?php echo $session; ?>">マイページ</a></td>
                <hr>
                <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                <br>
                <br>
                <hr>
                <h3>称号購入</h3>
                <table border="1">  
                    <tr>
                        <th>称号名</th>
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
                        $trophy_500004= htmlspecialchars($row['trophy_500004']);
                        $trophy_500005= htmlspecialchars($row['trophy_500005']);
                        $trophy_500006= htmlspecialchars($row['trophy_500006']);
                        $trophy_500007= htmlspecialchars($row['trophy_500007']);
                        $trophy_500008= htmlspecialchars($row['trophy_500008']);
                        $trophy_500009= htmlspecialchars($row['trophy_500009']);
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

                    if($trophy_100002 == 2)
                    {
                        ?>
                        <tr>
                            <td><font color="#22ff22">先行プレイヤー</font></td>
                            <td>0 N</td>
                            <td>-</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_100002"></dd>
                                <dd><input type="hidden" name="info" value="先行プレイヤー"></dd>
                                <dd><input type="hidden" name="value" value="0"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_200000 == 0)
                    {
                        ?>
                        <tr>
                            <td>ギャンブラー</td>
                            <td>1,000,000 N</td>
                            <td>-</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_200000"></dd>
                                <dd><input type="hidden" name="info" value="ギャンブラー"></dd>
                                <dd><input type="hidden" name="value" value="-1000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_300000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="cold"><b>S JP</b></span></td>
                            <td>10,000,000 N</td>
                            <td>S JP 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_300000"></dd>
                                <dd><input type="hidden" name="info" value="S JP"></dd>
                                <dd><input type="hidden" name="value" value="-10000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_300001 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="hot"><b>L JP</b></span></td>
                            <td>10,000,000 N</td>
                            <td>L JP 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_300001"></dd>
                                <dd><input type="hidden" name="info" value="L JP"></dd>
                                <dd><input type="hidden" name="value" value="-10000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_300002 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="gold"><b>JPの支配者</b></span></td>
                            <td>20,000,000 N</td>
                            <td>JPガチャ 一撃15億以上</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_300002"></dd>
                                <dd><input type="hidden" name="info" value="JPの支配者"></dd>
                                <dd><input type="hidden" name="value" value="-20000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_400000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="gold"><b>一等星</b></span></td>
                            <td>20,000,000 N</td>
                            <td>宝くじ 1等当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_400000"></dd>
                                <dd><input type="hidden" name="info" value="一等星"></dd>
                                <dd><input type="hidden" name="value" value="-20000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="purple"><b>Void</b></span></td>
                            <td>20,000,000 N</td>
                            <td>スロット[Re] Voidボーナス 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500000"></dd>
                                <dd><input type="hidden" name="info" value="Void"></dd>
                                <dd><input type="hidden" name="value" value="-20000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500004 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="purple"><b>Out Void</b></span></td>
                            <td>30,000,000 N</td>
                            <td>スロット[Re・改] Voidボーナス 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500004"></dd>
                                <dd><input type="hidden" name="info" value="Out Void"></dd>
                                <dd><input type="hidden" name="value" value="-30000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500001 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="metal_purple"><b>True Void</b></span></td>
                            <td>50,000,000 N</td>
                            <td>スロット[Re・絶] Voidボーナス 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500001"></dd>
                                <dd><input type="hidden" name="info" value="True Void"></dd>
                                <dd><input type="hidden" name="value" value="-50000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500002 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="metal_darkpurple"><b>我に従え</b></span></td>
                            <td>30,000,000 N</td>
                            <td>スロット[Curse] Heaven Zone 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500002"></dd>
                                <dd><input type="hidden" name="info" value="我に従え"></dd>
                                <dd><input type="hidden" name="value" value="-30000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500005 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="metal_darkpurple"><b>オレンジ君</b></span></td>
                            <td>50,000,000 N</td>
                            <td>スロット[Curse・改] Heaven Zone 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500005"></dd>
                                <dd><input type="hidden" name="info" value="オレンジ君"></dd>
                                <dd><input type="hidden" name="value" value="-50000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_500003 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="gaming_font"><b>絶対遵守</b></span></td>
                            <td>100,000,000 N</td>
                            <td>スロット[Curse・絶] Heaven Zone 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_500003"></dd>
                                <dd><input type="hidden" name="info" value="絶対遵守"></dd>
                                <dd><input type="hidden" name="value" value="-100000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_600000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="roar"><b>逃げちゃダメだ</b></span></td>
                            <td>20,000,000 N</td>
                            <td>チャンパチ[ロアー] 一撃3億以上</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_600000"></dd>
                                <dd><input type="hidden" name="info" value="逃げちゃダメだ"></dd>
                                <dd><input type="hidden" name="value" value="-20000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_600002 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="roar"><b>あんたバカァ？</b></span></td>
                            <td>50,000,000 N</td>
                            <td>チャンパチ[ロアー・改] 一撃12億以上</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_600002"></dd>
                                <dd><input type="hidden" name="info" value="あんたバカァ？"></dd>
                                <dd><input type="hidden" name="value" value="-50000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_600001 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="gaming_font"><b>未来への咆哮</b></span></td>
                            <td>100,000,000 N</td>
                            <td>チャンパチ[ロアー・絶] 一撃30億以上</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_600001"></dd>
                                <dd><input type="hidden" name="info" value="未来への咆哮"></dd>
                                <dd><input type="hidden" name="value" value="-100000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_700000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="gold"><b>50億円欲しい！</b></span></td>
                            <td>50,000,000 N</td>
                            <td>ネバーガチャ 50億N 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_700000"></dd>
                                <dd><input type="hidden" name="info" value="50億円欲しい！"></dd>
                                <dd><input type="hidden" name="value" value="-50000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_700001 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="metal_purple">マナサプライヤー</span></td>
                            <td>30,000,000 N</td>
                            <td>マナサプライヤーガチャ マナサプライヤーⅡ 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_700001"></dd>
                                <dd><input type="hidden" name="info" value="マナサプライヤー"></dd>
                                <dd><input type="hidden" name="value" value="-30000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_700002 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="metal_red">一石三鳥</span></td>
                            <td>10,000,000 N</td>
                            <td>ジュエリーガチャ ジュエリー3個 当選</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_700002"></dd>
                                <dd><input type="hidden" name="info" value="一石三鳥"></dd>
                                <dd><input type="hidden" name="value" value="-10000000"></dd>
                                <td><input type="submit" name="buy" value="購入"></td>
                            </form>
                        </tr>

                        <?php
                    }

                    if($trophy_900000 == 2)
                    {
                        ?>
                        <tr>
                            <td><span class="rainbowanimation"><b>Administrator</b></span></td>
                            <td>0 N</td>
                            <td>管理者専用称号</td>
                            <form action="trophy_buy.php" method="POST">
                                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                <dd><input type="hidden" name="change_trophy" value="trophy_900000"></dd>
                                <dd><input type="hidden" name="info" value="Administrator"></dd>
                                <dd><input type="hidden" name="value" value="0"></dd>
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