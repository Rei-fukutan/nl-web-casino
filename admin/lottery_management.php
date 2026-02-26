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

        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>【管理】宝くじ</title>
            </head>
            <body>
                    <h1><span class="cute">宝くじ</span></h1>
                    <form action="lottery_management.php" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <p><b>概要</b><br>
                    5000口以上購入が行われたら、一定期間後に当選抽選を行います。<br>
                    また、5001口以降は購入される度に還元率が同じになるように、<br>
                    当選金額が自動で変動します。<br>
                    </p>
                    <hr>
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

                    <form action="lottery_hit.php" method="POST">
                    <dt>確認ボタン</dt>
                    <dd><input type="checkbox" required></dd>
                    <dd><input type="checkbox" required></dd>
                    <dd><input type="checkbox" required></dd>
                    <input type="submit" name="delete" value="抽選を行う">
                    </form>
            
                    <hr>
        </body>
        </html>
    <?php
    $pdo  = null;
?>