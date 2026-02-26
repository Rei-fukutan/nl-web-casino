<?php
    function hit_first($sum,$pdo) {
        echo "<tr>";
        $hit = random_int(1, $sum);

        $sql = "SELECT * FROM t_lottery WHERE id = :hit";
        $all = $pdo->prepare($sql);
        $all->bindValue(':hit', "$hit");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $id= htmlspecialchars($row['id']);  
            $mcid= htmlspecialchars($row['mcid']);    
        }  
        echo "<td><span class=\"gold\">1等</span></td>";
        echo "<td>$id</td>";
        echo "<td>$mcid</td>";

        if($sum <= 5000) {
            $pay = 150000000;
        }
        else if($sum > 5000) {
            $pay = 150000000 + (($sum-5000) * 30000);
        }

        echo "<td>".number_format($pay)." N</td>";

        $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', "$mcid");
            $all->execute(); 

            while ($row = $all->fetch()) {
                $never= htmlspecialchars($row['never']);
            }  

            $value = $never + $pay;

            $division = "宝くじ";
            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"] ;

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division) VALUES ('$mcid','$pay','$ts','$ip','$division')");


            $sql = "UPDATE t_user SET never = :value WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':value', $value);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
            $all = $pdo->query($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
            while ($row = $all->fetch()) 
            {
                $trophy_400000= htmlspecialchars($row['trophy_400000']);
            }

            if($trophy_400000 == 0) {
                $change_trophy = 2;
                $sql = "UPDATE t_trophy SET trophy_400000 = :change_trophy WHERE mcid = :mcid";

                $all = $pdo->prepare($sql);
                $all->bindValue(':change_trophy', $change_trophy);
                $all->bindValue(':mcid', $mcid);
                $all->execute();
            }

            echo "</tr>";
    }

    function hit_second($sum,$pdo) {
        echo "<tr>";
        $hit = random_int(1, $sum);

        $sql = "SELECT * FROM t_lottery WHERE id = :hit";
        $all = $pdo->prepare($sql);
        $all->bindValue(':hit', "$hit");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $id= htmlspecialchars($row['id']);  
            $mcid= htmlspecialchars($row['mcid']);    
        }  
        echo "<td><span class=\"cold\">2等</span></td>";
        echo "<td>$id</td>";
        echo "<td>$mcid</td>";

        if($sum <= 5000) {
            $pay = 25000000;
        }
        else if($sum > 5000) {
            $pay = 25000000 + (($sum-5000) * 5000);
        }

        echo "<td>".number_format($pay)." N</td>";

        $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', "$mcid");
            $all->execute(); 

            while ($row = $all->fetch()) {
                $never= htmlspecialchars($row['never']);
            }  

            $value = $never + $pay;

            $division = "宝くじ";
            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"] ;

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division) VALUES ('$mcid','$pay','$ts','$ip','$division')");


            $sql = "UPDATE t_user SET never = :value WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':value', $value);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            echo "</tr>";
    }

    function hit_third($sum,$pdo) {
        echo "<tr>";
        $hit = random_int(1, $sum);

        $sql = "SELECT * FROM t_lottery WHERE id = :hit";
        $all = $pdo->prepare($sql);
        $all->bindValue(':hit', "$hit");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $id= htmlspecialchars($row['id']);  
            $mcid= htmlspecialchars($row['mcid']);    
        }  
        echo "<td><span class=\"hot\">3等</span></td>";
        echo "<td>$id</td>";
        echo "<td>$mcid</td>";

        if($sum <= 5000) {
            $pay = 15000000;
        }
        else if($sum > 5000) {
            $pay = 15000000 + (($sum-5000) * 1500);
        }

        echo "<td>".number_format($pay)." N</td>";

        $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', "$mcid");
            $all->execute(); 

            while ($row = $all->fetch()) {
                $never= htmlspecialchars($row['never']);
            }  

            $value = $never + $pay;

            $division = "宝くじ";
            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"] ;

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $pdo->exec("INSERT INTO t_history(mcid,value,ts,ip,division) VALUES ('$mcid','$pay','$ts','$ip','$division')");


            $sql = "UPDATE t_user SET never = :value WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':value', $value);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            echo "</tr>";
    }


    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:../user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

    date_default_timezone_set('Asia/Tokyo');

        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>【管理】宝くじ当選発表</title>
            </head>
            <body>
                    <h1><span class="cute">宝くじ当選発表</span></h1>
                    <form action="lottery_management.php" method="POST">
                        <input type="submit" value="戻る">
                    </form>
                    <hr>
                        <?php

                        $sql = "SELECT COUNT(*) FROM t_lottery";
                        $all = $pdo->query($sql);
                        $cnt_sum = $all->fetchColumn();

                        

                        ?>
                    <br>
                    <hr>
                    <b><u>総購入数 : <?php echo $cnt_sum; ?>口</u></b>
                    <table border="1">  
                        <tr>
                            <th>配当</th>
                            <th>当選ID</th>
                            <th>MCID</th>
                            <th>当選金額</th>
                        </tr>
                            <?php 
                            hit_first($cnt_sum,$pdo);
                            hit_second($cnt_sum,$pdo);
                            hit_second($cnt_sum,$pdo);
                            hit_second($cnt_sum,$pdo);
                            hit_second($cnt_sum,$pdo);
                            hit_second($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            hit_third($cnt_sum,$pdo);
                            ?>
                    </table>
                    <hr>
        </body>
        </html>
    <?php
    $sql = "DELETE FROM t_lottery";
    $all = $pdo->query($sql);
  
    $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_lottery";
    $all = $pdo->prepare($sql);
    $all->bindValue(':t_lottery', "t_lottery");
    $all->execute();

    $pdo  = null;
?>