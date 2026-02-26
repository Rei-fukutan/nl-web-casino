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
                <title>JPガチャ[絶] トップ</title>
            </head>
            <body>
                <div class="wrapper">
                    <h1><span class="gaming_font">JPガチャ[絶]</span></h1>
                    <form action="jpgt_top_o.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>

                        <?php

                        $sql = "SELECT * FROM t_jpgt_o";
                        $all = $pdo->query($sql);

                        $cnt_sum = 0;
                    
                        while ($row = $all->fetch()) 
                        {
                            $cnt= htmlspecialchars($row['cnt']);
                            
                            $cnt_sum += $cnt;
                        }

                        ?>
                    <br>
                    <hr>
                    <b><u>現在のハマり : <?php echo $cnt_sum; ?>回</u></b>
                    <table border="1">  
                        <tr>
                            <th></th>
                            <th>確率</th>
                            <th>現在の配当</th>
                            <th>配当式</th>
                        </tr>
                        <tr>
                            <td>S JP</td>
                            <td>0.0005%</td>
                            <td><?php echo number_format(6500000000 + ($cnt_sum * 10000)) ?>N</td>
                            <td>6,500,000,000+(回転数*10,000) + 10,000fpt</td>
                        </tr>
                        <tr>
                            <td>L JP</td>
                            <td>0.0005%</td>
                            <td><?php echo number_format(2500000000 + ($cnt_sum * 50000)) ?>N</td>
                            <td>2,500,000,000+(回転数*50,000) + 10,000fpt</td>
                        </tr>
                        <tr>
                            <td>ハズレ</td>
                            <td>99.999%</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </table>
                    <div class="jpgt">
                    <form action="jpgt_o.php" method="post">
                        <dd><input type="hidden" value="1" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="1回 100,000N">
                    </form>
                    <form action="jpgt_o.php" method="post">
                        <dd><input type="hidden" value="10" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="10回 1,000,000N">
                    </form>
                    <form action="jpgt_o.php" method="post">
                        <dd><input type="hidden" value="100" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="100回 10,000,000N">
                    </form>
                    <form action="jpgt_o.php" method="post">
                        <dd><input type="hidden" value="1000" name="cnt"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                        <input type="submit" value="1000回 100,000,000N">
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

    else if($count > 1)
    {
        echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
        
        date_default_timezone_set('Asia/Tokyo');
        ini_set('display_errors',1);

        sessionUpdate($mcid,$pdo);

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