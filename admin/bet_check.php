<?php
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

if(!empty($_POST['delete'])) {
  echo "データクリアを行いました。";

  $sql = "DELETE FROM t_bet";
  $all = $pdo->query($sql);

  $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_bet";
  $all = $pdo->prepare($sql);
  $all->bindValue(':t_bet', "t_bet");
  $all->execute();
}

if(isset($_POST['bet_delete'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    echo "ID$id : $mcid のBET削除を行いました。";

    $sql = "DELETE FROM t_bet WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();
}

if(isset($_POST['accept_update'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    $change_accept= $_POST["change_accept"];
    echo "ID$id : $mcid の受取変更を行いました。";

    $sql = "UPDATE t_bet SET accept = :change_accept WHERE id = :id";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_accept', $change_accept);
    $all->bindValue(':id', $id);
    $all->execute();
}

if(isset($_POST['pay_update'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    $change_pay= $_POST["change_pay"];
    echo "ID$id : $mcid の支払変更を行いました。";

    $sql = "UPDATE t_bet SET pay = :change_pay WHERE id = :id";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_pay', $change_pay);
    $all->bindValue(':id', $id);//bindValue関数 プリペアドステートメントで使用するSQL文の中で、プレースホルダーに値をバインドするための関数。プレースホルダとは、あとから入力される文字・値の代わりに、仮に入力されている文字や値のこと
    $all->execute(); //execute関数 プリペアドステートメントを実行する際に使われる関数
}

if(isset($_POST['winner_update'])) 
{
    $bet_player= $_POST["bet_player"];
    echo "$bet_player を勝者に設定しました。";

    $sql = "UPDATE t_bet SET result = 2";
    $all = $pdo->prepare($sql);
    $all->execute();

    $sql = "UPDATE t_bet SET result = 1 WHERE bet_player = :bet_player";
    $all = $pdo->prepare($sql);
    $all->bindValue(':bet_player', $bet_player);
    $all->execute();
}

if(isset($_POST['complete'])) 
{
    echo "賞金配布&データクリアを行いました。";

    $dividend_sum = 0;
    $sum = 0;

    $sql = "SELECT * FROM t_bet";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) 
    {
        $bet_value= htmlspecialchars($row['bet_value']);
        
        $sum += $bet_value;
    }

    $sql = "SELECT * FROM t_bet";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) {
        $id= htmlspecialchars($row['id']);
        $mcid= htmlspecialchars($row['mcid']);
        $bet_value= htmlspecialchars($row['bet_value']);
        $bet_player= htmlspecialchars($row['bet_player']);
        $ts= htmlspecialchars($row['ts']);
        $ip= htmlspecialchars($row['ip']);
        $result= htmlspecialchars($row['result']);

        $bet_sql = "SELECT * FROM t_bet WHERE bet_player = :bet_player";
        $bet_all = $pdo->prepare($bet_sql);
        $bet_all->bindValue(':bet_player', $bet_player);
        $bet_all->execute(); 

        $bet_sum = 0;
    
        while ($bet_row = $bet_all->fetch()) 
        {
            $bet_value_all= htmlspecialchars($bet_row['bet_value']);
            
            $bet_sum += $bet_value_all;
        }

        if($bet_sum > 0)
        {
            $mag = round(($sum / $bet_sum) *0.9,2);
        }
        else
        {
            $mag = 0;
        }

        if($mag < 1.1)
        {
            $mag = 1.10;
        }

        if($result == 1)
        {
            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"];
            neverUpdate($mcid,$bet_value*$mag,$ts,$ip,"BET","HIT","None",$pdo);
            echo "<br>ID$id : $mcid に".number_format($bet_value*$mag)." Nを付与しました。";
        }
    }
    $sql = "DELETE FROM t_bet";
    $all = $pdo->query($sql);

    $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_bet";
    $all = $pdo->prepare($sql);
    $all->bindValue(':t_bet', "t_bet");
    $all->execute();
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../css/style.css">
  <title>BET確認ページ(運営用)</title>
</head>
<body>

  <hr>
  <h1><span class="purple">BET確認ページ(運営用)</span></h1>

  <form action="bet_check.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <hr>
  <form action="bet_check.php" method="POST">

      <dt><b>確認ボタン</b></dt>
      <dd><input type="checkbox" required></dd>
      <dd><input type="checkbox" required></dd>
      <dd><input type="checkbox" required></dd>
      <input type="submit" name="delete" value="データクリア">
    </form>
    <hr>
    <table border="1">
            <tr>
            <th>ユーザー名</th>
            <th>総BET額</th>
            <th>賞金倍率</th>
            <th>勝者変更</th>
            </tr>

            <?php

            $sql = "SELECT * FROM t_bet";
            $all = $pdo->query($sql);

            $sum = 0;
        
            while ($row = $all->fetch()) 
            {
                $bet_value= htmlspecialchars($row['bet_value']);
                
                $sum += $bet_value;
            }

            echo "<h2>現在のBET総額 : ".number_format($sum)." N</h2>";
    $sql = "SELECT * FROM t_player WHERE active = 1";
    $all = $pdo->query($sql);
    
    while ($row = $all->fetch()) 
    {
        echo "<tr>";
        $bet_player= htmlspecialchars($row['mcid']);

        $trophy_sql = "SELECT * FROM t_user WHERE mcid = :bet_player";
        $trophy_all = $pdo->prepare($trophy_sql);
        $trophy_all->bindValue(':bet_player', "$bet_player");
        $trophy_all->execute(); 

        while ($trophy_row = $trophy_all->fetch()) {
            $bet_trophy= $trophy_row['set_trophy'];   
        }   

        echo "<td>《".$bet_trophy."》".$bet_player."</td> ";

        $bet_sql = "SELECT * FROM t_bet WHERE bet_player = :bet_player";
        $bet_all = $pdo->prepare($bet_sql);
        $bet_all->bindValue(':bet_player', $bet_player);
        $bet_all->execute(); 

        $bet_sum = 0;
    
        while ($bet_row = $bet_all->fetch()) 
        {
            $bet_value= htmlspecialchars($bet_row['bet_value']);
            
            $bet_sum += $bet_value;
        }

        echo "<td>".number_format($bet_sum)."</td>";

        if($bet_sum > 0)
        {
            $mag = round(($sum / $bet_sum) *0.9,2);
        }
        else
        {
            $mag = 0;
        }

        if($mag < 1.1)
        {
            $mag = 1.1;
        }

        ?>
        <td><?php echo $mag; ?>倍</td> 
        
        <form method="POST" action="bet_check.php">
            <dd><input type="hidden" name="bet_player" value="<?php echo $bet_player?>"></dd>
            <td><input type="submit" name="winner_update" value="変更"></td>
        </form>

        </tr>

        <?php
    }
    ?>

</table>
<hr>
    <hr>
    <?php
    echo "<br>総BET件数：";
    $sql = "SELECT COUNT(*) FROM t_bet";
    $all = $pdo->query($sql);
    echo $all->fetchColumn();
    ?>

            <table border="1">  
              <tr>
              <th>ID</th>
              <th>MCID</th>
              <th>BET金額</th>
              <th>BETユーザー</th>
              <th>タイムスタンプ</th>
              <th>IP</th>
              <th>結果</th>
              <th>賞金倍率</th>
              <th>勝利時配当</th>
            </tr>

            <?php
            $dividend_sum = 0;

            $sql = "SELECT * FROM t_bet";
            $all = $pdo->query($sql);
            while ($row = $all->fetch()) {
                $id= htmlspecialchars($row['id']);
                $mcid= htmlspecialchars($row['mcid']);
                $bet_value= htmlspecialchars($row['bet_value']);
                $bet_player= htmlspecialchars($row['bet_player']);
                $ts= htmlspecialchars($row['ts']);
                $ip= htmlspecialchars($row['ip']);
                $result= htmlspecialchars($row['result']);
                
                ?>

            

              <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $mcid; ?></td>
                <td><?php echo number_format($bet_value); ?></td>
                <td><?php echo $bet_player; ?></td>
                <td><?php echo $ts; ?></td>
                <td><?php echo $ip; ?></td>

                <?php

                if($result == 0)
                {
                  echo "<td><font color =\"black\">末確定</font></td>";
                }
                else if($result == 1)
                {
                  echo "<td><font color =\"red\">WIN</font></td>";
                }
                else if($result == 2)
                {
                  echo "<td><font color =\"blue\">LOSE</font></td>";
                }

                $bet_sql = "SELECT * FROM t_bet WHERE bet_player = :bet_player";
                $bet_all = $pdo->prepare($bet_sql);
                $bet_all->bindValue(':bet_player', $bet_player);
                $bet_all->execute(); 

                $bet_sum = 0;
            
                while ($bet_row = $bet_all->fetch()) 
                {
                    $bet_value_all= htmlspecialchars($bet_row['bet_value']);
                    
                    $bet_sum += $bet_value_all;
                }

                if($bet_sum > 0)
                {
                    $mag = round(($sum / $bet_sum) *0.9,2);
                }
                else
                {
                    $mag = 0;
                }

                if($mag < 1.1)
                {
                    $mag = 1.10;
                }

                if($result == 1)
                {
                    $dividend_sum = $dividend_sum + ($bet_value*$mag);
                }

                ?>
                <td><?php echo $mag; ?>倍</td> 
                <td><?php echo number_format($bet_value*$mag); ?> N</td>
                </tr>
                <?php

                echo "</tr>";
            }
        ?>
        </table>
        <h4>配当合計 : <?php echo number_format($dividend_sum); ?></h4>
        <hr>
        <form action="bet_check.php" method="POST">
    <h3>賞金配布&データクリア</h3><br>
      <dt><b>確認ボタン</b></dt>
      <dd><input type="checkbox" required></dd>
      <dd><input type="checkbox" required></dd>
      <dd><input type="checkbox" required></dd>
      <input type="submit" name="complete" value="賞金配布&データクリア">
    </form>
<br>
</body>
</html>
<?php
$pdo  = null;
?>