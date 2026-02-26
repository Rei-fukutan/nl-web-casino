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
                <title>名前色選択</title>
            </head>
            <body>
                <div class="wrapper">
                    <h1>名前色選択</h1>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br>
                    <br>
                    <hr>
                    <h3>選択可能な名前色</h3>
                    <table border="1">  
                        <tr>
                            <th>サンプル</th>
                            <th>変更</th>
                        </tr>
                    
                    <?php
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

                            if($namespan_00 == 1)
                            {
                                ?>
                                <tr>
                                    <td><b><span class="normal"><?php echo $mcid; ?></span></b></td>
                                    <form action="namespan_update.php" method="POST">
                                        <dd><input type="hidden" name="namespan" value="normal"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }
                            if($namespan_01 == 1)
                            {
                                ?>
                                <tr>
                                    <td><b><span class="vip"><?php echo $mcid; ?></span></b></td>
                                    <form action="namespan_update.php" method="POST">
                                        <dd><input type="hidden" name="namespan" value="vip"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }
                            if($namespan_02 == 1)
                            {
                                ?>
                                <tr>
                                    <td><b><span class="gold"><?php echo $mcid; ?></span></b></td>
                                    <form action="namespan_update.php" method="POST">
                                        <dd><input type="hidden" name="namespan" value="gold"></dd>
                                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                        <td><input type="submit" name="update" value="変更"></td>
                                    </form>
                                </tr>

                                <?php
                            }
                            if($namespan_03 == 1)
                            {
                                ?>
                                <tr>
                                    <td><b><span class="gaming_font"><?php echo $mcid; ?></span></b></td>
                                    <form action="namespan_update.php" method="POST">
                                        <dd><input type="hidden" name="namespan" value="gaming_font"></dd>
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