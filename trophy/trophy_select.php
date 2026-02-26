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
                <title>称号選択</title>
            </head>
            <body>
                <div class="wrapper">
                    <h1>称号選択</h1>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br>
                    <br>
                    <hr>
                    <h3>選択可能な称号</h3>
                    <table border="1">  
                        <tr>
                            <th>称号名</th>
                            <th>変更</th>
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

                            if($trophy_100000 == 1)
                            {
                                ?>
                                <tr>
                                    <td>新人</td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="新人"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_100001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><font color="#ff44ff">Idea Suppoter</font></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<font color=&quot;#ff44ff&quot;>Idea Suppoter</font>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_100002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><font color="#22ff22">先行プレイヤー</font></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<font color=&quot;#22ff22&quot;>先行プレイヤー</font>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_200000 == 1)
                            {
                                ?>
                                <tr>
                                    <td>ギャンブラー</td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="ギャンブラー"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_300000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="cold"><b>S JP</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;cold&quot;><b>S JP</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_300001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="hot"><b>L JP</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;hot&quot;><b>L JP</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_300002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gold"><b>JPの支配者</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gold&quot;><b>JPの支配者</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_400000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gold"><b>一等星</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gold&quot;><b>一等星</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="purple"><b>Void</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;purple&quot;><b>Void</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500004 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="purple"><b>Out Void</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;purple&quot;><b>Out Void</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="metal_purple"><b>True Void</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;metal_purple&quot;><b>True Void</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="metal_darkpurple"><b>我に従え</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;metal_darkpurple&quot;><b>我に従え</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500005 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="metal_darkpurple"><b>オレンジ君</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;metal_darkpurple&quot;><b>オレンジ君</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_500003 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gaming_font"><b>絶対遵守</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gaming_font&quot;>絶対遵守</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_600000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="roar">逃げちゃダメだ</span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;roar&quot;>逃げちゃダメだ</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_600002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="roar">あんたバカァ？</span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;roar&quot;>あんたバカァ？</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_600001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gaming_font">未来への咆哮</span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gaming_font&quot;>未来への咆哮</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_700000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gold"><b>50億円欲しい！</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gold&quot;><b>50億円欲しい！</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_700001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="metal_purple">マナサプライヤー</span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;metal_purple&quot;>マナサプライヤー</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_700002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="metal_red">一石三鳥</span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;metal_red&quot;>一石三鳥</span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_900000 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="rainbowanimation"><b>Administrator</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;rainbowanimation&quot;><b>Administrator</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_900001 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="vip"><b>VIP</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;vip&quot;><b>VIP</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_900002 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gold"><b>Premium</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gold&quot;><b>Premium</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }

                            if($trophy_900003 == 1)
                            {
                                ?>
                                <tr>
                                    <td><span class="gaming_font"><b>諭吉の一撃</b></span></td>
                                    <form action="trophy_update.php" method="POST">
                                        <dd><input type="hidden" name="trophy" value="<span class=&quot;gaming_font&quot;><b>諭吉の一撃</b></span>"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }
                        }

                        ?>
                    
            
                <footer class="footer">
                        <p></p>
                </footer>
            </div>
        </body>
        </html>

    <?php

    if($count == 1)
    {
    }

    else if(isset($_GET["session"]))
    {
        echo "セッションが期限切れです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }
    else
    {
        echo "不明なエラーです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }

    $pdo  = null;
?>